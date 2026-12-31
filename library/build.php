<?php

/**
 * Joins the chosen components into one CSS and one JavaScript file for each project.
 *
 * Browser:      http://localhost/web-development/library/build.php
 * Command line: php library/build.php                       (rebuild all projects)
 *               php library/build.php project-a             (rebuild one project)
 *               php library/build.php project-a modal tabs  (create or change a project)
 *
 * Projects are saved in projects.json. A component is found automatically when its page has data-library blocks.
 */

declare(strict_types=1);

const ROOT = __DIR__ . '/..';
const OUTPUT = __DIR__ . '/dist';
const PROJECTS = __DIR__ . '/projects.json';

/** Returns ['core' => string, 'components' => [name => ['file', 'css', 'js', 'core']]]. */
function findComponents(): array
{
    $core = '';
    $components = [];
    $files = array_merge(
        glob(ROOT . '/ui-ux-components/*.html'),
        glob(ROOT . '/form-component/*.html'),
        glob(ROOT . '/web-components/*/*.html')
    );

    foreach ($files as $path) {
        $file = substr($path, strlen(ROOT) + 1);
        $html = str_replace("\r\n", "\n", file_get_contents($path));
        preg_match_all('~<(style|script) data-library="([a-z0-9-]+)">\n?(.*?)</\1>~s', $html, $blocks, PREG_SET_ORDER);
        $usesCore = in_array('core', array_column($blocks, 2), true);

        foreach ($blocks as [, $tag, $name, $code]) {
            $code = rtrim($code) . "\n";
            if ($name === 'core') {
                if ($core !== '' && $core !== $code) {
                    throw new RuntimeException("The core script in $file is different from the other files.");
                }
                $core = $code;
                continue;
            }
            $components[$name] ??= ['file' => $file, 'css' => '', 'js' => '', 'core' => $usesCore];
            if ($components[$name]['file'] !== $file) {
                throw new RuntimeException("Both $file and {$components[$name]['file']} use the name \"$name\".");
            }
            $components[$name][$tag === 'style' ? 'css' : 'js'] .= $code;
        }
    }
    ksort($components);

    return ['core' => $core, 'components' => $components];
}

/** Removes comments and unneeded spaces. Text inside quotes is not changed. */
function minifyCss(string $css): string
{
    $string = '"(?:\\\\.|[^"\\\\])*"(*SKIP)(*FAIL)';
    $css = preg_replace("~$string|/\*.*?\*/~s", '', $css);
    $css = preg_replace("~$string|\s+~", ' ', $css);
    $css = preg_replace("~$string|\s*([{};,])\s*~", '$1', $css);

    return trim(str_replace(';}', '}', $css)) . "\n";
}

/** Removes whole-line comments, indentation and empty lines. It does not rewrite code, so it is always safe. */
function minifyJs(string $js): string
{
    if (str_contains($js, '`')) {
        return $js; // spaces inside template strings matter
    }
    $js = preg_replace('~^[ \t]*/\*.*?\*/[ \t]*$~ms', '', $js);
    $js = preg_replace('~^[ \t]*//.*$~m', '', $js);

    return ltrim(preg_replace('~^\s+~m', '', $js));
}

/** Returns [project name => [component names]]. */
function loadProjects(): array
{
    if (!is_file(PROJECTS)) {
        return [];
    }
    $projects = json_decode(file_get_contents(PROJECTS), true);
    if (!is_array($projects)) {
        throw new RuntimeException('library/projects.json is not valid JSON.');
    }

    return $projects;
}

/** "Project A" becomes "project-a", so the name is always a safe folder name. */
function projectName(string $name): string
{
    $name = trim(preg_replace('~[^a-z0-9]+~', '-', strtolower($name)), '-');
    if ($name === '') {
        throw new RuntimeException('Enter a project name with letters or numbers.');
    }

    return $name;
}

/** Writes one project's files to dist/<name>/. */
function build(array $library, string $name, array $names): void
{
    if (!$names) {
        throw new RuntimeException('Choose at least one component.');
    }
    $unknown = array_diff($names, array_keys($library['components']));
    if ($unknown) {
        throw new RuntimeException('Unknown component: ' . implode(', ', $unknown) . '.');
    }

    $chosen = array_intersect_key($library['components'], array_flip($names));
    $css = implode("\n", array_filter(array_column($chosen, 'css')));
    $js = implode("\n", array_filter(array_column($chosen, 'js')));
    if (in_array(true, array_column($chosen, 'core'), true)) {
        $js = $library['core'] . "\n" . $js;
    }

    $header = "/* wd library for $name: " . implode(', ', array_keys($chosen)) . " */\n";
    $folder = OUTPUT . "/$name";
    if (!is_dir($folder) && !mkdir($folder, 0777, true)) {
        throw new RuntimeException("Could not create library/dist/$name.");
    }
    $files = [
        'wd.css'     => $css,
        'wd.min.css' => minifyCss($css),
        'wd.js'      => $js,
        'wd.min.js'  => minifyJs($js),
    ];
    foreach ($files as $file => $content) {
        if (file_put_contents("$folder/$file", $header . $content) === false) {
            throw new RuntimeException("Could not write library/dist/$name/$file.");
        }
    }
}

/** Builds a project first, then saves it, so a project with an error is never saved. */
function saveProject(array $library, array $projects, string $name, array $names): void
{
    build($library, $name, $names);
    $projects[$name] = array_values($names);
    ksort($projects);
    if (file_put_contents(PROJECTS, json_encode($projects, JSON_PRETTY_PRINT) . "\n", LOCK_EX) === false) {
        throw new RuntimeException('Could not write library/projects.json.');
    }
}

/** Rebuilds every project and returns [name => error message, or '' if it worked]. */
function rebuildAll(array $library, array $projects): array
{
    $results = [];
    foreach ($projects as $name => $names) {
        try {
            build($library, (string) $name, $names);
            $results[$name] = '';
        } catch (RuntimeException $e) {
            $results[$name] = $e->getMessage();
        }
    }

    return $results;
}

// ---------- Command line ----------
if (PHP_SAPI === 'cli') {
    try {
        $library = findComponents();
        $projects = loadProjects();
        $arguments = array_slice($argv, 1);
        if (!$arguments) {
            $results = rebuildAll($library, $projects);
            echo $results ? '' : "No projects yet.\n";
            foreach ($results as $name => $message) {
                echo "$name: " . ($message ?: 'done') . "\n";
            }
            exit(array_filter($results) ? 1 : 0);
        }

        $name = projectName(array_shift($arguments));
        saveProject($library, $projects, $name, $arguments ?: $projects[$name] ?? []);
        echo "Done: library/dist/$name/\n";
    } catch (RuntimeException $e) {
        fwrite(STDERR, 'Error: ' . $e->getMessage() . "\n");
        exit(1);
    }
    exit;
}

// ---------- Browser, on this computer only ----------
$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$otherSite = !in_array($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'none', ['none', 'same-origin'], true);
if (!$local || ($otherSite && $_SERVER['REQUEST_METHOD'] === 'POST')) {
    http_response_code(403);
    exit('This page only works on the local computer.');
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES);
}

function text(array $input, string $key): string
{
    return is_string($input[$key] ?? null) ? $input[$key] : '';
}

$library = ['components' => []];
$projects = $results = [];
$current = $typedName = $error = '';
$chosen = [];

try {
    $library = findComponents();
    $projects = loadProjects();
    $action = $_SERVER['REQUEST_METHOD'] === 'POST' ? text($_POST, 'action') : '';
    $current = isset($projects[text($_GET, 'project')]) ? text($_GET, 'project') : '';
    $chosen = $projects[$current] ?? [];

    if ($action === 'rebuild') {
        $results = rebuildAll($library, $projects);
    } elseif ($action === 'build') {
        $typedName = text($_POST, 'name');
        $chosen = array_values(array_filter((array) ($_POST['components'] ?? []), 'is_string'));
        $name = $current ?: projectName($typedName);
        if (!$current && isset($projects[$name])) {
            throw new RuntimeException("The project \"$name\" already exists. Open it from the project list, or use another name.");
        }
        saveProject($library, $projects, $name, $chosen);
        header('Location: ?project=' . rawurlencode($name) . '&built=1');
        exit;
    }
} catch (RuntimeException $e) {
    $error = $e->getMessage();
}

$built = !$error && !$results && $current && isset($_GET['built']);
$failed = array_filter($results);
$heading = $current ?: 'New project';
$status = $error || $failed ? 'Error: ' : ($built || $results ? 'Done: ' : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($status . $heading) ?> - Build the library</title>
<style>
  body { max-width: 640px; margin: 2rem auto; padding: 0 1rem; color: #1a1a1a; font: 1rem/1.5 system-ui, sans-serif; overflow-wrap: anywhere; }
  nav ul { display: flex; flex-wrap: wrap; gap: .5rem; padding: 0; list-style: none; }
  nav a { display: block; padding: .5rem 1rem; border: 1px solid #767676; border-radius: 6px; color: #1d4ed8; }
  nav a[aria-current] { border-color: #1d4ed8; background: #1d4ed8; color: #fff; }
  fieldset { min-width: 0; margin: 0 0 1rem; padding: .5rem 1rem; border: 1px solid #767676; border-radius: 8px; }
  legend, .label { font-weight: 600; }
  .label { display: block; }
  .check { display: flex; align-items: center; gap: .75rem; min-height: 44px; cursor: pointer; }
  [type="checkbox"] { flex-shrink: 0; width: 20px; height: 20px; }
  [type="text"] { box-sizing: border-box; width: 100%; min-height: 44px; padding: 0 .75rem; border: 1px solid #767676; border-radius: 6px; font: inherit; }
  small { color: #475569; }
  button { min-height: 44px; padding: 0 1.5rem; border: 1px solid #1d4ed8; border-radius: 6px; background: #1d4ed8; color: #fff; font: inherit; cursor: pointer; }
  .second { background: #fff; color: #1d4ed8; }
  :focus-visible { outline: 3px solid #1d4ed8; outline-offset: 2px; }
  .message { margin: 1rem 0; padding: .25rem 1rem; border-left: 4px solid #15803d; background: #f0fdf4; }
  .error { border-color: #b91c1c; background: #fef2f2; }
</style>
</head>
<body>
<main>
<h1>Build the library</h1>

<?php if ($error): ?>
<div class="message error" role="alert"><p><strong>Error:</strong> <?= e($error) ?></p></div>
<?php elseif ($built): ?>
<div class="message" role="status">
  <p><strong>Done.</strong> The files are in <code>library/dist/<?= e($current) ?>/</code>:</p>
  <ul>
<?php foreach (glob(OUTPUT . "/$current/wd.*") as $path): ?>
    <li><?= e(basename($path)) ?>, <?= number_format(filesize($path) / 1024, 1) ?> KB</li>
<?php endforeach ?>
  </ul>
</div>
<?php elseif ($results): ?>
<div class="message<?= $failed ? ' error' : '' ?>" role="<?= $failed ? 'alert' : 'status' ?>">
  <p><strong><?= $failed ? 'Some projects were not rebuilt.' : 'All projects were rebuilt.' ?></strong></p>
  <ul>
<?php foreach ($results as $name => $message): ?>
    <li><?= e((string) $name) ?>: <?= e($message ?: 'done') ?></li>
<?php endforeach ?>
  </ul>
</div>
<?php endif ?>

<?php if ($projects): ?>
<nav aria-label="Projects">
  <ul>
    <li><a href="?"<?= $current === '' ? ' aria-current="page"' : '' ?>>New project</a></li>
<?php foreach (array_keys($projects) as $name): ?>
    <li><a href="?project=<?= e(rawurlencode((string) $name)) ?>"<?= (string) $name === $current ? ' aria-current="page"' : '' ?>><?= e((string) $name) ?></a></li>
<?php endforeach ?>
  </ul>
</nav>
<form method="post" action="?"><button class="second" name="action" value="rebuild">Rebuild all projects</button></form>
<?php endif ?>

<h2><?= e($heading) ?></h2>
<form method="post" action="?<?= $current ? 'project=' . e(rawurlencode($current)) : '' ?>">
<?php if (!$current): ?>
  <p>
    <label class="label" for="name">Project name (required)</label>
    <input type="text" id="name" name="name" value="<?= e($typedName) ?>" required aria-describedby="name-help">
    <small id="name-help">Used as the folder name: "Project A" becomes project-a.</small>
  </p>
<?php endif ?>
  <fieldset>
    <legend>Components (choose at least one)</legend>
<?php foreach ($library['components'] as $name => $component): ?>
    <label class="check">
      <input type="checkbox" name="components[]" value="<?= e((string) $name) ?>"<?= in_array((string) $name, $chosen, true) ? ' checked' : '' ?>>
      <span><?= e((string) $name) ?><br><small><?= e($component['file']) ?></small></span>
    </label>
<?php endforeach ?>
  </fieldset>
  <button name="action" value="build"><?= $current ? 'Save and build' : 'Create and build' ?></button>
</form>
</main>
</body>
</html>
