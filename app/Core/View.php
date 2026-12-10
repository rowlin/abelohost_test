<?php

declare(strict_types=1);

namespace Core;

use Core\Interfaces\RenderInterface;
use Smarty\Smarty;

final class View implements RenderInterface
{
    private Smarty $smarty;

    public function __construct(array $config)
    {
        foreach (['compile_dir', 'cache_dir'] as $key) {
            $dir = $config[$key];
            if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
                throw new \RuntimeException("Cannot create Smarty directory: {$dir}");
            }
        }

        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir($config['template_dir']);
        $this->smarty->setCompileDir($config['compile_dir']);
        $this->smarty->setCacheDir($config['cache_dir']);
        $this->smarty->setEscapeHtml(true);
    }

    public function render(string $template, array $data = []): void
    {
        $this->smarty->assign($data);
        $this->smarty->display($template);
    }
}
