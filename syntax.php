<?php

/**
 * DokuWiki Plugin VegaLite (Syntax Component)
 *
 * @license GPL 2 http://www.gnu.org/licenses/gpl-2.0.html
 * @author  Robert Weinmeister <develop@weinmeister.org>
 */

declare(strict_types=1);

if (!defined('DOKU_INC'))
{
    die();
}

use dokuwiki\Parsing\Parser;

class syntax_plugin_vegalite extends \dokuwiki\Extension\SyntaxPlugin
{
    protected string $id = '';
    protected string $vegaliteContent = '';

    /** @inheritDoc */
    function getType(): string {
        return 'container';
    }

    /** @inheritDoc */
    public function getPType(): string {
        return 'block';
    }

    /** @inheritDoc */
    function getSort(): int {
        return 150;
    }

    /**
    * Entry pattern for Vega-Lite
    *
    * @param string $mode Parser mode
    * @return void
    */
    public function connectTo($mode): void {
        $this->Lexer->addEntryPattern(
            '<vegalite\b(?=[ \t>])[^>\r\n]*>(?=.*?</vegalite>)',
            $mode,
            'plugin_vegalite');
    }

    /**
     * Exit pattern for Vega-Lite
     *
     * @return void
     */
    function postConnect(): void {
        $this->Lexer->addExitPattern(
            '</vegalite>',
            'plugin_vegalite'
        );
    }

    /**
     * Handles the matched text based on the lexer state
     *
     * @param string $match Matched text from the lexer
     * @param int $state Current lexer state (DOKU_LEXER_ENTER, DOKU_LEXER_UNMATCHED, DOKU_LEXER_EXIT)
     * @param Doku_Handler $handler DokuWiki handler instance
     * @return array Array with the state and processed match
     */
    function handle($match, $state, $pos, Doku_Handler $handler): array {
        return [$state, $match];
    }

    /**
    * Render xhtml output or metadata
    */
    function render($mode, Doku_Renderer $renderer, $indata)
    {
        if($mode == 'xhtml'){
            list($state, $match) = $indata;
            switch ($state) {
                case DOKU_LEXER_ENTER:
                    if (!preg_match('/\A<vegalite(?:\s+([^\s>]+)(?:\s+([^\s>]+))?)?>\z/', $match, $values)) {
                        throw new InvalidArgumentException('Invalid Vega-Lite container dimensions.');
                    }
                    $divwidth = $values[1] ?? 'auto';
                    $divheight = $values[2] ?? 'auto';
                    foreach ([$divwidth, $divheight] as $size) {
                        if (!preg_match('/\A(?:auto|0|(?:\d+(?:\.\d+)?|\.\d+)(?:%|px|em|rem|vw|vh|vmin|vmax|ch|ex|cm|mm|in|pt|pc|q))\z/i', $size)) {
                            throw new InvalidArgumentException('Vega-Lite dimensions must be auto, zero, or a non-negative CSS length or percentage.');
                        }
                    }
                    $divwidth = htmlspecialchars($divwidth, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    $divheight = htmlspecialchars($divheight, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    $this->id = uniqid('vegalite-');
                    $html = '<div id="'.$this->id.'" class="vegalite" style="position: relative; width:'.$divwidth.'; height:'.$divheight.'"></div>' . "\r\n";
                    $this->vegaliteContent .= $html;
                break;
                case DOKU_LEXER_UNMATCHED:
                    $spec = json_decode($match, false, 512, JSON_THROW_ON_ERROR);
                    if (!is_object($spec)) {
                        throw new InvalidArgumentException('Vega-Lite specifications must be JSON objects.');
                    }
                    $encodedSpec = json_encode(
                        $spec,
                        JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                    );
                    $this->vegaliteContent .=
'<script type="text/javascript">
    if (!window.vegalite_specs)
        window.vegalite_specs = {};
    window.vegalite_specs["'.$this->id.'"] = '.$encodedSpec.";
</script>";
                break;
                case DOKU_LEXER_EXIT:
                    $this->vegaliteContent .= "";
                    
                    $renderer->doc .= $this->vegaliteContent;
                    $this->vegaliteContent = '';
                break;
            }
            return true;
        }
        return false;
    }
}