<?php
$d = new RecursiveDirectoryIterator('c:/xampp/htdocs/Lab_PhpMVCPDO_CrudTienda/tienda');
foreach (new RecursiveIteratorIterator($d) as $f) {
    if ($f->isFile() && $f->getExtension() === 'php') {
        $c = file_get_contents($f->getPathname());
        if (strpos($c, '/tienda/public/') !== false) {
            file_put_contents($f->getPathname(), str_replace('/tienda/public/', '/Lab_PhpMVCPDO_CrudTienda/tienda/public/', $c));
        }
    }
}
echo "Done";
