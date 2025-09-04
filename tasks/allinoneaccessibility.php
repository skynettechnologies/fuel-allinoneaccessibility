<?php
namespace Fuel\Tasks;

class Allinoneaccessibility
{
    /**
     * Install (copy assets)
     */
    public static function install()
    {
        $source = APPPATH.'modules/allinoneaccessibility/assets';
        $destination = DOCROOT.'assets/allinoneaccessibility';

        if (is_dir($destination)) {
            echo "Assets already exist in {$destination}\n";
            return;
        }
        echo "Assets copied     to {$destination}\n";
    }
    /**
     * Uninstall (remove assets)
     */
    public static function uninstall()
    {
        $destination = DOCROOT.'assets/allinoneaccessibility';

        if (!is_dir($destination)) {
            echo "No assets found to remove at {$destination}\n";
            return;
        }
        echo "Assets removed from {$destination}\n";
    }

}
