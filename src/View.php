<?php

declare(strict_types=1);

namespace App;

use Smarty\Smarty;

final class View
{
    private Smarty $smarty;

    public function __construct(string $templatesDir, string $compileDir)
    {
        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir($templatesDir);
        $this->smarty->setCompileDir($compileDir);
        $this->smarty->setEscapeHtml(true);
    }

    /**
     * Renders a template with the given data
     */
    public function render(string $template, array $data = []): string
    {
        $page = $this->smarty->createTemplate($template);
        $page->assign($data);

        return $page->fetch();
    }
}
