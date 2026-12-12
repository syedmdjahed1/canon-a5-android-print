<?php
$root = 'c:\\xampp\\htdocs\\andorid-print-sdk';
$orig = $root . '\\jp.co.canon.android.printservice.plugin_2.13.2.apk';
$ppdDir = $root . '\\decoded\\assets\\driver\\ppd';
$out = $root . '\\build\\orig-patched.apk';

if (!is_dir(dirname($out))) {
    mkdir(dirname($out), 0777, true);
}
if (file_exists($out)) {
    unlink($out);
}

$replacements = [];
foreach (glob($ppdDir . '\\*.ppd') as $path) {
    $replacements['assets/driver/ppd/' . basename($path)] = $path;
}
echo 'Replacing ' . count($replacements) . " PPD files\n";

$zin = new ZipArchive();
if ($zin->open($orig) !== true) {
    fwrite(STDERR, "Failed to open original APK\n");
    exit(1);
}

// Copy to out first, then mutate — preserves compression methods better
if (!copy($orig, $out)) {
    fwrite(STDERR, "Failed to copy APK\n");
    exit(1);
}
$zin->close();

$z = new ZipArchive();
if ($z->open($out) !== true) {
    fwrite(STDERR, "Failed to open patched APK\n");
    exit(1);
}

// Remove META-INF signature entries
$toDelete = [];
for ($i = 0; $i < $z->numFiles; $i++) {
    $name = $z->getNameIndex($i);
    if (strpos($name, 'META-INF/') === 0) {
        $toDelete[] = $name;
    }
}
foreach ($toDelete as $name) {
    $z->deleteName($name);
}
echo 'Stripped META-INF entries: ' . count($toDelete) . "\n";

$replaced = 0;
foreach ($replacements as $zipPath => $filePath) {
    $stat = $z->statName($zipPath);
    if ($stat === false) {
        echo "WARN missing in APK: $zipPath\n";
        continue;
    }
    $data = file_get_contents($filePath);
    // Replace content; ZipArchive::addFromString after delete
    $z->deleteName($zipPath);
    $z->addFromString($zipPath, $data);
    $replaced++;
}
echo "Replaced PPDs: $replaced\n";
$z->close();
echo 'Wrote ' . $out . ' size ' . filesize($out) . "\n";
