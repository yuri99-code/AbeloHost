<?php

namespace App\Core;

use App\Helpers\Utils;
use Smarty;

class View {
    private Smarty $smarty;

    public function __construct() {
        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir( Utils::root_dir() . '/templates' );
        $this->smarty->setCompileDir( Utils::root_dir() . '/var/compile' );
        $this->smarty->setCacheDir( Utils::root_dir() . '/var/cache' );

    }

    public function render( string $template, array $data = [] ): void {
        foreach ( $data as $key => $value ) {
            $this->smarty->assign( $key, $value );
        }
        $this->smarty->display( $template );
    }
}
