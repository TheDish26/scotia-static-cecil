<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* partials/metatags.html.twig */
class __TwigTemplate_d8a610c834ba7017934f0b63b1c0d824 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'content' => [$this, 'block_content'],
            'title' => [$this, 'block_title'],
            'description' => [$this, 'block_description'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 2
        $context["title_html"] = ((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 2, $this->source); })()))) : (""));
        // line 3
        if (( !array_key_exists("title", $context) || Twig\Extension\CoreExtension::testEmpty((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 3, $this->source); })())))) {
            // line 4
            $context["title_divider"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "metatags", [], "any", false, true, false, 4), "title", [], "any", false, true, false, 4), "divider", [], "any", true, true, false, 4)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 4, $this->source); })()), "metatags", [], "any", false, false, false, 4), "title", [], "any", false, false, false, 4), "divider", [], "any", false, false, false, 4), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 4), "title", [], "any", false, true, false, 4), "divider", [], "any", true, true, false, 4)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 4, $this->source); })()), "metatags", [], "any", false, false, false, 4), "title", [], "any", false, false, false, 4), "divider", [], "any", false, false, false, 4), " &middot; ")) : (" &middot; ")))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 4), "title", [], "any", false, true, false, 4), "divider", [], "any", true, true, false, 4)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 4, $this->source); })()), "metatags", [], "any", false, false, false, 4), "title", [], "any", false, false, false, 4), "divider", [], "any", false, false, false, 4), " &middot; ")) : (" &middot; "))));
            // line 5
            $context["title_only"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "metatags", [], "any", false, true, false, 5), "title", [], "any", false, true, false, 5), "only", [], "any", true, true, false, 5)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 5, $this->source); })()), "metatags", [], "any", false, false, false, 5), "title", [], "any", false, false, false, 5), "only", [], "any", false, false, false, 5), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 5), "title", [], "any", false, true, false, 5), "only", [], "any", true, true, false, 5)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 5, $this->source); })()), "metatags", [], "any", false, false, false, 5), "title", [], "any", false, false, false, 5), "only", [], "any", false, false, false, 5), false)) : (false)))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 5), "title", [], "any", false, true, false, 5), "only", [], "any", true, true, false, 5)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 5, $this->source); })()), "metatags", [], "any", false, false, false, 5), "title", [], "any", false, false, false, 5), "only", [], "any", false, false, false, 5), false)) : (false))));
            // line 6
            $context["title_pagination_shownumber"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "metatags", [], "any", false, true, false, 6), "title", [], "any", false, true, false, 6), "pagination", [], "any", false, true, false, 6), "shownumber", [], "any", true, true, false, 6)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 6, $this->source); })()), "metatags", [], "any", false, false, false, 6), "title", [], "any", false, false, false, 6), "pagination", [], "any", false, false, false, 6), "shownumber", [], "any", false, false, false, 6), (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 6), "title", [], "any", false, true, false, 6), "pagination", [], "any", false, true, false, 6), "shownumber", [], "any", true, true, false, 6) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 6, $this->source); })()), "metatags", [], "any", false, false, false, 6), "title", [], "any", false, false, false, 6), "pagination", [], "any", false, false, false, 6), "shownumber", [], "any", false, false, false, 6)))) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 6, $this->source); })()), "metatags", [], "any", false, false, false, 6), "title", [], "any", false, false, false, 6), "pagination", [], "any", false, false, false, 6), "shownumber", [], "any", false, false, false, 6)) : (true)))) : ((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 6), "title", [], "any", false, true, false, 6), "pagination", [], "any", false, true, false, 6), "shownumber", [], "any", true, true, false, 6) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 6, $this->source); })()), "metatags", [], "any", false, false, false, 6), "title", [], "any", false, false, false, 6), "pagination", [], "any", false, false, false, 6), "shownumber", [], "any", false, false, false, 6)))) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 6, $this->source); })()), "metatags", [], "any", false, false, false, 6), "title", [], "any", false, false, false, 6), "pagination", [], "any", false, false, false, 6), "shownumber", [], "any", false, false, false, 6)) : (true))));
            // line 7
            $context["title_pagination_label"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "metatags", [], "any", false, true, false, 7), "title", [], "any", false, true, false, 7), "pagination", [], "any", false, true, false, 7), "label", [], "any", true, true, false, 7)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 7, $this->source); })()), "metatags", [], "any", false, false, false, 7), "title", [], "any", false, false, false, 7), "pagination", [], "any", false, false, false, 7), "label", [], "any", false, false, false, 7), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 7), "title", [], "any", false, true, false, 7), "pagination", [], "any", false, true, false, 7), "label", [], "any", true, true, false, 7)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 7, $this->source); })()), "metatags", [], "any", false, false, false, 7), "title", [], "any", false, false, false, 7), "pagination", [], "any", false, false, false, 7), "label", [], "any", false, false, false, 7), "Page %s")) : ("Page %s")))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 7), "title", [], "any", false, true, false, 7), "pagination", [], "any", false, true, false, 7), "label", [], "any", true, true, false, 7)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 7, $this->source); })()), "metatags", [], "any", false, false, false, 7), "title", [], "any", false, false, false, 7), "pagination", [], "any", false, false, false, 7), "label", [], "any", false, false, false, 7), "Page %s")) : ("Page %s"))));
            // line 8
            $context["title"] = $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 8, $this->source); })()), "title", [], "any", false, false, false, 8)));
            // line 9
            $context["title_html"] = (((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 9, $this->source); })()) . (isset($context["title_divider"]) || array_key_exists("title_divider", $context) ? $context["title_divider"] : (function () { throw new RuntimeError('Variable "title_divider" does not exist.', 9, $this->source); })())) . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 9, $this->source); })()), "title", [], "any", false, false, false, 9)));
            // line 10
            if ((($tmp = (isset($context["title_only"]) || array_key_exists("title_only", $context) ? $context["title_only"] : (function () { throw new RuntimeError('Variable "title_only" does not exist.', 10, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 11
                $context["title_html"] = (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 11, $this->source); })());
            }
            // line 13
            if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 13, $this->source); })()), "type", [], "any", false, false, false, 13) == "homepage")) {
                // line 14
                $context["title"] = (($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 14, $this->source); })()), "title", [], "any", false, false, false, 14)) . (isset($context["title_divider"]) || array_key_exists("title_divider", $context) ? $context["title_divider"] : (function () { throw new RuntimeError('Variable "title_divider" does not exist.', 14, $this->source); })())) . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "baseline", [], "any", true, true, false, 14)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 14, $this->source); })()), "baseline", [], "any", false, false, false, 14), "")) : (""))));
                // line 15
                $context["title_html"] = (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 15, $this->source); })());
                // line 16
                if (((isset($context["title_only"]) || array_key_exists("title_only", $context) ? $context["title_only"] : (function () { throw new RuntimeError('Variable "title_only" does not exist.', 16, $this->source); })()) || Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "baseline", [], "any", true, true, false, 16)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 16, $this->source); })()), "baseline", [], "any", false, false, false, 16), "")) : (""))))) {
                    // line 17
                    $context["title"] = $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 17, $this->source); })()), "title", [], "any", false, false, false, 17));
                    // line 18
                    $context["title_html"] = (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 18, $this->source); })());
                }
            }
            // line 21
            if ((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "paginator", [], "any", false, true, false, 21), "current", [], "any", true, true, false, 21)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 21, $this->source); })()), "paginator", [], "any", false, false, false, 21), "current", [], "any", false, false, false, 21), 0)) : (0)) > 1)) {
                // line 22
                if ((($tmp = (isset($context["title_pagination_shownumber"]) || array_key_exists("title_pagination_shownumber", $context) ? $context["title_pagination_shownumber"] : (function () { throw new RuntimeError('Variable "title_pagination_shownumber" does not exist.', 22, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 23
                    $context["title"] = (($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 23, $this->source); })()), "title", [], "any", false, false, false, 23)) . (isset($context["title_divider"]) || array_key_exists("title_divider", $context) ? $context["title_divider"] : (function () { throw new RuntimeError('Variable "title_divider" does not exist.', 23, $this->source); })())) . Twig\Extension\CoreExtension::sprintf((isset($context["title_pagination_label"]) || array_key_exists("title_pagination_label", $context) ? $context["title_pagination_label"] : (function () { throw new RuntimeError('Variable "title_pagination_label" does not exist.', 23, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 23, $this->source); })()), "paginator", [], "any", false, false, false, 23), "current", [], "any", false, false, false, 23)));
                    // line 24
                    $context["title_html"] = (((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 24, $this->source); })()) . (isset($context["title_divider"]) || array_key_exists("title_divider", $context) ? $context["title_divider"] : (function () { throw new RuntimeError('Variable "title_divider" does not exist.', 24, $this->source); })())) . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 24, $this->source); })()), "title", [], "any", false, false, false, 24)));
                    // line 25
                    if ((($tmp = (isset($context["title_only"]) || array_key_exists("title_only", $context) ? $context["title_only"] : (function () { throw new RuntimeError('Variable "title_only" does not exist.', 25, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 26
                        $context["title_html"] = (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 26, $this->source); })());
                    }
                }
            }
        }
        // line 32
        $context["description"] = $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "description", [], "any", true, true, false, 32)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 32, $this->source); })()), "description", [], "any", false, false, false, 32), CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 32, $this->source); })()), "description", [], "any", false, false, false, 32))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 32, $this->source); })()), "description", [], "any", false, false, false, 32))));
        // line 34
        $context["keywords"] = $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::merge($this->extensions['Cecil\Renderer\Extension\Core']->iterable(((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "tags", [], "any", true, true, false, 34)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 34, $this->source); })()), "tags", [], "any", false, false, false, 34), [])) : ([]))), $this->extensions['Cecil\Renderer\Extension\Core']->iterable(((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "keywords", [], "any", true, true, false, 34)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 34, $this->source); })()), "keywords", [], "any", false, false, false, 34), [])) : ([])))));
        // line 36
        if (( !array_key_exists("author", $context) || Twig\Extension\CoreExtension::testEmpty((isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 36, $this->source); })())))) {
            // line 37
            $context["author"] = $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "author", [], "any", true, true, false, 37)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 37, $this->source); })()), "author", [], "any", false, false, false, 37), ((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "author", [], "any", true, true, false, 37)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 37, $this->source); })()), "author", [], "any", false, false, false, 37), "")) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "author", [], "any", true, true, false, 37)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 37, $this->source); })()), "author", [], "any", false, false, false, 37), "")) : ("")))));
        }
        // line 39
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 39, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 40
            if ((($tmp =  !is_iterable((isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 40, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 41
                $context["author"] = ["name" => (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 41, $this->source); })())];
            }
            // line 43
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "firstname", [], "any", true, true, false, 43) && CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "lastname", [], "any", true, true, false, 43))) {
                // line 44
                $context["author"] = Twig\Extension\CoreExtension::merge((isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 44, $this->source); })()), ["name" => (($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 44, $this->source); })()), "firstname", [], "any", false, false, false, 44)) . " ") . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 44, $this->source); })()), "lastname", [], "any", false, false, false, 44)))]);
            }
        }
        // line 48
        $context["robots"] = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "metatags", [], "any", false, true, false, 48), "robots", [], "any", true, true, false, 48)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 48, $this->source); })()), "metatags", [], "any", false, false, false, 48), "robots", [], "any", false, false, false, 48), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 48), "robots", [], "any", true, true, false, 48)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 48, $this->source); })()), "metatags", [], "any", false, false, false, 48), "robots", [], "any", false, false, false, 48), "index,follow")) : ("index,follow")))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 48), "robots", [], "any", true, true, false, 48)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 48, $this->source); })()), "metatags", [], "any", false, false, false, 48), "robots", [], "any", false, false, false, 48), "index,follow")) : ("index,follow"))));
        // line 49
        if ((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "paginator", [], "any", false, true, false, 49), "current", [], "any", true, true, false, 49)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 49, $this->source); })()), "paginator", [], "any", false, false, false, 49), "current", [], "any", false, false, false, 49), 0)) : (0)) > 1)) {
            // line 50
            $context["robots"] = "noindex,follow";
        }
        // line 53
        if ((($tmp = (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 53), "favicon", [], "any", false, true, false, 53), "enabled", [], "any", true, true, false, 53) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 53, $this->source); })()), "metatags", [], "any", false, false, false, 53), "favicon", [], "any", false, false, false, 53), "enabled", [], "any", false, false, false, 53)))) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 53, $this->source); })()), "metatags", [], "any", false, false, false, 53), "favicon", [], "any", false, false, false, 53), "enabled", [], "any", false, false, false, 53)) : (true))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 54
            $context["favicon_defaults"] = ["icon" => [32, 57, 76, 96, 128, 192, 228], "shortcut icon" => [196], "apple-touch-icon" => [120, 152, 180]];
        }
        // line 61
        if ((( !array_key_exists("image", $context) || Twig\Extension\CoreExtension::testEmpty((isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 61, $this->source); })()))) && (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "metatags", [], "any", false, true, false, 61), "image", [], "any", false, true, false, 61), "enabled", [], "any", true, true, false, 61) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 61, $this->source); })()), "metatags", [], "any", false, false, false, 61), "image", [], "any", false, false, false, 61), "enabled", [], "any", false, false, false, 61)))) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 61, $this->source); })()), "metatags", [], "any", false, false, false, 61), "image", [], "any", false, false, false, 61), "enabled", [], "any", false, false, false, 61)) : ((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 61), "image", [], "any", false, true, false, 61), "enabled", [], "any", true, true, false, 61) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 61, $this->source); })()), "metatags", [], "any", false, false, false, 61), "image", [], "any", false, false, false, 61), "enabled", [], "any", false, false, false, 61)))) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 61, $this->source); })()), "metatags", [], "any", false, false, false, 61), "image", [], "any", false, false, false, 61), "enabled", [], "any", false, false, false, 61)) : (true)))))) {
            // line 62
            $context["image"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "image", [], "any", true, true, false, 62)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 62, $this->source); })()), "image", [], "any", false, false, false, 62), ((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "image", [], "any", true, true, false, 62)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 62, $this->source); })()), "image", [], "any", false, false, false, 62))) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "image", [], "any", true, true, false, 62)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 62, $this->source); })()), "image", [], "any", false, false, false, 62))) : (""))));
        }
        // line 65
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "videos", [], "any", true, true, false, 65) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 65, $this->source); })()), "videos", [], "any", false, false, false, 65), 0, [], "array", false, false, false, 65))) {
            // line 66
            $context["video"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 66, $this->source); })()), "videos", [], "any", false, false, false, 66), 0, [], "array", false, false, false, 66);
        }
        // line 69
        $context["opengraph"] = ["locale" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 70
(isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 70, $this->source); })()), "language", [], "any", false, false, false, 70), "locale", [], "any", false, false, false, 70), "site_name" => CoreExtension::getAttribute($this->env, $this->source,         // line 71
(isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 71, $this->source); })()), "title", [], "any", false, false, false, 71), "type" => "website", "title" =>         // line 73
(isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 73, $this->source); })()), "description" =>         $this->unwrap()->renderBlock("description", $context, $blocks), "url" => $this->extensions['Cecil\Renderer\Extension\Core']->url($context,         // line 75
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 75, $this->source); })()), ["canonical" => true])];
        // line 77
        if ((($tmp = (((array_key_exists("image", $context) &&  !(null === $context["image"]))) ? ($context["image"]) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 78
            if ((($tmp =  !$this->extensions['Cecil\Renderer\Extension\Core']->isAsset((isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 78, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 79
                $context["image_asset"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset((isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 79, $this->source); })()));
            } else {
                // line 81
                $context["image_asset"] = (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 81, $this->source); })());
            }
            // line 83
            $context["opengraph"] = Twig\Extension\CoreExtension::merge((isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 83, $this->source); })()), ["image" => $this->extensions['Cecil\Renderer\Extension\Core']->resize((isset($context["image_asset"]) || array_key_exists("image_asset", $context) ? $context["image_asset"] : (function () { throw new RuntimeError('Variable "image_asset" does not exist.', 83, $this->source); })()), 1200)]);
        }
        // line 85
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 85, $this->source); })()), "section", [], "any", false, false, false, 85) == ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 85), "articles", [], "any", true, true, false, 85)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 85, $this->source); })()), "metatags", [], "any", false, false, false, 85), "articles", [], "any", false, false, false, 85), "blog")) : ("blog")))) {
            // line 86
            $context["opengraph"] = Twig\Extension\CoreExtension::merge((isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 86, $this->source); })()), ["type" => "article"]);
        }
        // line 88
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "opengraph", [], "any", true, true, false, 88) || CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "opengraph", [], "any", true, true, false, 88))) {
            // line 89
            $context["opengraph"] = Twig\Extension\CoreExtension::merge((isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 89, $this->source); })()), ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "opengraph", [], "any", true, true, false, 89)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 89, $this->source); })()), "opengraph", [], "any", false, false, false, 89), CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 89, $this->source); })()), "opengraph", [], "any", false, false, false, 89))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 89, $this->source); })()), "opengraph", [], "any", false, false, false, 89))));
        }
        // line 91
        if ((($tmp = (((array_key_exists("video", $context) &&  !(null === $context["video"]))) ? ($context["video"]) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 92
            $context["video_asset"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset((isset($context["video"]) || array_key_exists("video", $context) ? $context["video"] : (function () { throw new RuntimeError('Variable "video" does not exist.', 92, $this->source); })()));
            // line 93
            $context["opengraph"] = Twig\Extension\CoreExtension::merge((isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 93, $this->source); })()), ["type" => "video"]);
            // line 94
            $context["opengraph"] = Twig\Extension\CoreExtension::merge((isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 94, $this->source); })()), ["video" => (isset($context["video_asset"]) || array_key_exists("video_asset", $context) ? $context["video_asset"] : (function () { throw new RuntimeError('Variable "video_asset" does not exist.', 94, $this->source); })())]);
        }
        // line 97
        $context["facebook"] = ["id" => "", "firstname" => ((CoreExtension::getAttribute($this->env, $this->source,         // line 99
($context["author"] ?? null), "firstname", [], "any", true, true, false, 99)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 99, $this->source); })()), "firstname", [], "any", false, false, false, 99), "")) : ("")), "lastname" => ((CoreExtension::getAttribute($this->env, $this->source,         // line 100
($context["author"] ?? null), "lastname", [], "any", true, true, false, 100)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 100, $this->source); })()), "lastname", [], "any", false, false, false, 100), "")) : ("")), "username" => ""];
        // line 103
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 103), "facebook", [], "any", true, true, false, 103) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "social", [], "any", false, true, false, 103), "facebook", [], "any", true, true, false, 103))) {
            // line 104
            $context["facebook"] = Twig\Extension\CoreExtension::merge((isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 104, $this->source); })()), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 104), "facebook", [], "any", true, true, false, 104)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 104, $this->source); })()), "social", [], "any", false, false, false, 104), "facebook", [], "any", false, false, false, 104), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 104, $this->source); })()), "social", [], "any", false, false, false, 104), "facebook", [], "any", false, false, false, 104))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 104, $this->source); })()), "social", [], "any", false, false, false, 104), "facebook", [], "any", false, false, false, 104))));
        }
        // line 107
        $context["twitter"] = ["site" => "", "creator" => ""];
        // line 111
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 111), "twitter", [], "any", true, true, false, 111) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "social", [], "any", false, true, false, 111), "twitter", [], "any", true, true, false, 111))) {
            // line 112
            if ((($tmp =  !is_iterable(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 112), "twitter", [], "any", true, true, false, 112)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 112, $this->source); })()), "social", [], "any", false, false, false, 112), "twitter", [], "any", false, false, false, 112), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 112, $this->source); })()), "social", [], "any", false, false, false, 112), "twitter", [], "any", false, false, false, 112))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 112, $this->source); })()), "social", [], "any", false, false, false, 112), "twitter", [], "any", false, false, false, 112))))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 113
                $context["twitter"] = Twig\Extension\CoreExtension::merge((isset($context["twitter"]) || array_key_exists("twitter", $context) ? $context["twitter"] : (function () { throw new RuntimeError('Variable "twitter" does not exist.', 113, $this->source); })()), ["site" => ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 113), "twitter", [], "any", true, true, false, 113)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 113, $this->source); })()), "social", [], "any", false, false, false, 113), "twitter", [], "any", false, false, false, 113), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 113, $this->source); })()), "social", [], "any", false, false, false, 113), "twitter", [], "any", false, false, false, 113))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 113, $this->source); })()), "social", [], "any", false, false, false, 113), "twitter", [], "any", false, false, false, 113)))]);
            } else {
                // line 115
                $context["twitter"] = Twig\Extension\CoreExtension::merge((isset($context["twitter"]) || array_key_exists("twitter", $context) ? $context["twitter"] : (function () { throw new RuntimeError('Variable "twitter" does not exist.', 115, $this->source); })()), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 115), "twitter", [], "any", true, true, false, 115)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 115, $this->source); })()), "social", [], "any", false, false, false, 115), "twitter", [], "any", false, false, false, 115), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 115, $this->source); })()), "social", [], "any", false, false, false, 115), "twitter", [], "any", false, false, false, 115))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 115, $this->source); })()), "social", [], "any", false, false, false, 115), "twitter", [], "any", false, false, false, 115))));
            }
        }
        // line 119
        $context["mastodon"] = ["creator" => ""];
        // line 122
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 122), "mastodon", [], "any", true, true, false, 122) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "social", [], "any", false, true, false, 122), "mastodon", [], "any", true, true, false, 122))) {
            // line 123
            if ((($tmp =  !is_iterable(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 123), "mastodon", [], "any", true, true, false, 123)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 123, $this->source); })()), "social", [], "any", false, false, false, 123), "mastodon", [], "any", false, false, false, 123), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 123, $this->source); })()), "social", [], "any", false, false, false, 123), "mastodon", [], "any", false, false, false, 123))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 123, $this->source); })()), "social", [], "any", false, false, false, 123), "mastodon", [], "any", false, false, false, 123))))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 124
                $context["mastodon"] = Twig\Extension\CoreExtension::merge((isset($context["mastodon"]) || array_key_exists("mastodon", $context) ? $context["mastodon"] : (function () { throw new RuntimeError('Variable "mastodon" does not exist.', 124, $this->source); })()), ["creator" => ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 124), "mastodon", [], "any", true, true, false, 124)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 124, $this->source); })()), "social", [], "any", false, false, false, 124), "mastodon", [], "any", false, false, false, 124), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 124, $this->source); })()), "social", [], "any", false, false, false, 124), "mastodon", [], "any", false, false, false, 124))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 124, $this->source); })()), "social", [], "any", false, false, false, 124), "mastodon", [], "any", false, false, false, 124)))]);
            } else {
                // line 126
                $context["mastodon"] = Twig\Extension\CoreExtension::merge((isset($context["mastodon"]) || array_key_exists("mastodon", $context) ? $context["mastodon"] : (function () { throw new RuntimeError('Variable "mastodon" does not exist.', 126, $this->source); })()), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", false, true, false, 126), "mastodon", [], "any", true, true, false, 126)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 126, $this->source); })()), "social", [], "any", false, false, false, 126), "mastodon", [], "any", false, false, false, 126), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 126, $this->source); })()), "social", [], "any", false, false, false, 126), "mastodon", [], "any", false, false, false, 126))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 126, $this->source); })()), "social", [], "any", false, false, false, 126), "mastodon", [], "any", false, false, false, 126))));
            }
        }
        // line 129
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 130
        yield "
    <title>";
        // line 131
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <meta name=\"description\" content=\"";
        // line 132
        yield from $this->unwrap()->yieldBlock('description', $context, $blocks);
        yield "\">";
        // line 133
        if (is_iterable((isset($context["keywords"]) || array_key_exists("keywords", $context) ? $context["keywords"] : (function () { throw new RuntimeError('Variable "keywords" does not exist.', 133, $this->source); })()))) {
            yield "
    <meta name=\"keywords\" content=\"";
            // line 134
            yield Twig\Extension\CoreExtension::join((isset($context["keywords"]) || array_key_exists("keywords", $context) ? $context["keywords"] : (function () { throw new RuntimeError('Variable "keywords" does not exist.', 134, $this->source); })()), ", ");
            yield "\">";
        }
        // line 136
        if ((($tmp = (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 136, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <meta name=\"author\" content=\"";
            // line 137
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 137, $this->source); })()), "name", [], "any", false, false, false, 137));
            yield "\">";
        }
        // line 138
        yield "
    <meta name=\"robots\" content=\"";
        // line 139
        yield (isset($context["robots"]) || array_key_exists("robots", $context) ? $context["robots"] : (function () { throw new RuntimeError('Variable "robots" does not exist.', 139, $this->source); })());
        yield "\">";
        // line 141
        yield $this->env->getRuntime('Twig\Extra\Cache\CacheRuntime')->getCache()->get((("metatags_favicon" . "__") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["cecil"]) || array_key_exists("cecil", $context) ? $context["cecil"] : (function () { throw new RuntimeError('Variable "cecil" does not exist.', 141, $this->source); })()), "version", [], "any", false, false, false, 141)), function (\Symfony\Contracts\Cache\ItemInterface $item) use ($context, $macros, $blocks) {
            return \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 142
                if ((($tmp = (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 142), "favicon", [], "any", false, true, false, 142), "enabled", [], "any", true, true, false, 142) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 142, $this->source); })()), "metatags", [], "any", false, false, false, 142), "favicon", [], "any", false, false, false, 142), "enabled", [], "any", false, false, false, 142)))) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 142, $this->source); })()), "metatags", [], "any", false, false, false, 142), "favicon", [], "any", false, false, false, 142), "enabled", [], "any", false, false, false, 142)) : (true))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 144
                    $context["favicon_ico"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset("favicon.ico", ["ignore_missing" => true]);
                    // line 145
                    if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["favicon_ico"]) || array_key_exists("favicon_ico", $context) ? $context["favicon_ico"] : (function () { throw new RuntimeError('Variable "favicon_ico" does not exist.', 145, $this->source); })()), "missing", [], "any", false, false, false, 145)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "
    <link rel=\"icon\" href=\"";
                        // line 146
                        yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["favicon_ico"]) || array_key_exists("favicon_ico", $context) ? $context["favicon_ico"] : (function () { throw new RuntimeError('Variable "favicon_ico" does not exist.', 146, $this->source); })()), ["canonical" => true]);
                        yield "\" type=\"image/x-icon\">
    <link rel=\"shortcut icon\" href=\"";
                        // line 147
                        yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["favicon_ico"]) || array_key_exists("favicon_ico", $context) ? $context["favicon_ico"] : (function () { throw new RuntimeError('Variable "favicon_ico" does not exist.', 147, $this->source); })()), ["canonical" => true]);
                        yield "\" type=\"image/x-icon\">";
                    }
                    // line 150
                    $context["favicon_svg"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset("favicon.svg", ["ignore_missing" => true]);
                    // line 151
                    if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["favicon_svg"]) || array_key_exists("favicon_svg", $context) ? $context["favicon_svg"] : (function () { throw new RuntimeError('Variable "favicon_svg" does not exist.', 151, $this->source); })()), "missing", [], "any", false, false, false, 151)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "
    <link rel=\"icon\" sizes=\"any\" href=\"";
                        // line 152
                        yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["favicon_svg"]) || array_key_exists("favicon_svg", $context) ? $context["favicon_svg"] : (function () { throw new RuntimeError('Variable "favicon_svg" does not exist.', 152, $this->source); })()), ["canonical" => true]);
                        yield "\" type=\"image/svg+xml\">";
                    }
                    // line 155
                    $context["favicon_asset"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 155), "favicon", [], "any", false, true, false, 155), "image", [], "any", true, true, false, 155)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 155, $this->source); })()), "metatags", [], "any", false, false, false, 155), "favicon", [], "any", false, false, false, 155), "image", [], "any", false, false, false, 155), "favicon.png")) : ("favicon.png")), ["ignore_missing" => true]);
                    // line 156
                    if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["favicon_asset"]) || array_key_exists("favicon_asset", $context) ? $context["favicon_asset"] : (function () { throw new RuntimeError('Variable "favicon_asset" does not exist.', 156, $this->source); })()), "missing", [], "any", false, false, false, 156)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 157
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "metatags", [], "any", false, true, false, 157), "favicon", [], "any", false, true, false, 157), "sizes", [], "any", true, true, false, 157)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 157, $this->source); })()), "metatags", [], "any", false, false, false, 157), "favicon", [], "any", false, false, false, 157), "sizes", [], "any", false, false, false, 157), (isset($context["favicon_defaults"]) || array_key_exists("favicon_defaults", $context) ? $context["favicon_defaults"] : (function () { throw new RuntimeError('Variable "favicon_defaults" does not exist.', 157, $this->source); })()))) : ((isset($context["favicon_defaults"]) || array_key_exists("favicon_defaults", $context) ? $context["favicon_defaults"] : (function () { throw new RuntimeError('Variable "favicon_defaults" does not exist.', 157, $this->source); })()))));
                        foreach ($context['_seq'] as $context["favicon_variant"] => $context["favicon_sizes"]) {
                            // line 158
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::filter($this->env, Twig\Extension\CoreExtension::reverse($this->env->getCharset(), Twig\Extension\CoreExtension::sort($this->env, $context["favicon_sizes"])), function ($__size__) use ($context, $macros) { $context["size"] = $__size__; return (CoreExtension::getAttribute($this->env, $this->source, (isset($context["favicon_asset"]) || array_key_exists("favicon_asset", $context) ? $context["favicon_asset"] : (function () { throw new RuntimeError('Variable "favicon_asset" does not exist.', 158, $this->source); })()), "width", [], "any", false, false, false, 158) >= $context["size"]); }));
                            foreach ($context['_seq'] as $context["_key"] => $context["size"]) {
                                yield "
    <link rel=\"";
                                // line 159
                                yield $context["favicon_variant"];
                                yield "\" sizes=\"";
                                yield $context["size"];
                                yield "x";
                                yield $context["size"];
                                yield "\" href=\"";
                                yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, $this->extensions['Cecil\Renderer\Extension\Core']->resize((isset($context["favicon_asset"]) || array_key_exists("favicon_asset", $context) ? $context["favicon_asset"] : (function () { throw new RuntimeError('Variable "favicon_asset" does not exist.', 159, $this->source); })()), $context["size"]), ["canonical" => true]);
                                yield "\" type=\"";
                                yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["favicon_asset"]) || array_key_exists("favicon_asset", $context) ? $context["favicon_asset"] : (function () { throw new RuntimeError('Variable "favicon_asset" does not exist.', 159, $this->source); })()), "subtype", [], "any", false, false, false, 159);
                                yield "\">";
                            }
                            $_parent = $context['_parent'];
                            unset($context['_seq'], $context['_key'], $context['size'], $context['_parent']);
                            $context = array_intersect_key($context, $_parent) + $_parent;
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['favicon_variant'], $context['favicon_sizes'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                    }
                }
                yield from [];
            })());;
        })
;
        // line 166
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "prev", [], "any", false, true, false, 166), "path", [], "any", true, true, false, 166)) {
            yield "
    <link rel=\"prev\" href=\"";
            // line 167
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 167, $this->source); })()), "prev", [], "any", false, false, false, 167), ["canonical" => true]);
            yield "\">";
        }
        // line 169
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "next", [], "any", false, true, false, 169), "path", [], "any", true, true, false, 169)) {
            yield "
    <link rel=\"next\" href=\"";
            // line 170
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 170, $this->source); })()), "next", [], "any", false, false, false, 170), ["canonical" => true]);
            yield "\">";
        }
        // line 173
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "paginator", [], "any", false, true, false, 173), "pages", [], "any", true, true, false, 173)) {
            yield "
    <link rel=\"first\" href=\"";
            // line 174
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 174, $this->source); })()), "paginator", [], "any", false, false, false, 174), "links", [], "any", false, false, false, 174), "first", [], "any", false, false, false, 174), ["canonical" => true]);
            yield "\">";
            // line 175
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "paginator", [], "any", false, true, false, 175), "links", [], "any", false, true, false, 175), "prev", [], "any", true, true, false, 175)) {
                yield "
    <link rel=\"prev\" href=\"";
                // line 176
                yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 176, $this->source); })()), "paginator", [], "any", false, false, false, 176), "links", [], "any", false, false, false, 176), "prev", [], "any", false, false, false, 176), ["canonical" => true]);
                yield "\">";
            }
            // line 178
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "paginator", [], "any", false, true, false, 178), "links", [], "any", false, true, false, 178), "next", [], "any", true, true, false, 178)) {
                yield "
    <link rel=\"next\" href=\"";
                // line 179
                yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 179, $this->source); })()), "paginator", [], "any", false, false, false, 179), "links", [], "any", false, false, false, 179), "next", [], "any", false, false, false, 179), ["canonical" => true]);
                yield "\">";
            }
            // line 180
            yield "
    <link rel=\"last\" href=\"";
            // line 181
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 181, $this->source); })()), "paginator", [], "any", false, false, false, 181), "links", [], "any", false, false, false, 181), "last", [], "any", false, false, false, 181), ["canonical" => true]);
            yield "\">";
        }
        // line 184
        yield Twig\Extension\CoreExtension::include($this->env, $context, "partials/alternates.html.twig", ["title" => (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 184, $this->source); })()), "page" => (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 184, $this->source); })())], false);
        // line 185
        yield Twig\Extension\CoreExtension::include($this->env, $context, "partials/feeds-from-section.html.twig", ["title" => (isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 185, $this->source); })()), "page" => (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 185, $this->source); })())], false);
        // line 187
        yield Twig\Extension\CoreExtension::include($this->env, $context, "partials/alternates-languages.html.twig", ["page" => (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 187, $this->source); })())], false);
        // line 189
        if (array_key_exists("video_asset", $context)) {
            yield "
    <link rel=\"preload\" href=\"";
            // line 190
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["video_asset"]) || array_key_exists("video_asset", $context) ? $context["video_asset"] : (function () { throw new RuntimeError('Variable "video_asset" does not exist.', 190, $this->source); })()));
            yield "\" as=\"video\" type=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["video_asset"]) || array_key_exists("video_asset", $context) ? $context["video_asset"] : (function () { throw new RuntimeError('Variable "video_asset" does not exist.', 190, $this->source); })()), "subtype", [], "any", false, false, false, 190);
            yield "\">";
        }
        // line 193
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::filter($this->env, ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", true, true, false, 193)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 193, $this->source); })()), "social", [], "any", false, false, false, 193), ((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "social", [], "any", true, true, false, 193)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 193, $this->source); })()), "social", [], "any", false, false, false, 193), [])) : ([])))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "social", [], "any", true, true, false, 193)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 193, $this->source); })()), "social", [], "any", false, false, false, 193), [])) : ([])))), function ($__v__) use ($context, $macros) { $context["v"] = $__v__; return CoreExtension::getAttribute($this->env, $this->source, ($context["v"] ?? null), "url", [], "array", true, true, false, 193); }));
        foreach ($context['_seq'] as $context["_key"] => $context["social"]) {
            yield "
    <link rel=\"me\" href=\"";
            // line 194
            yield CoreExtension::getAttribute($this->env, $this->source, $context["social"], "url", [], "any", false, false, false, 194);
            yield "\">";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['social'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 196
        yield "
    <meta property=\"og:locale\" content=\"";
        // line 197
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 197, $this->source); })()), "locale", [], "any", false, false, false, 197);
        yield "\">
    <meta property=\"og:site_name\" content=\"";
        // line 198
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 198, $this->source); })()), "site_name", [], "any", false, false, false, 198);
        yield "\">
    <meta property=\"og:type\" content=\"";
        // line 199
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 199, $this->source); })()), "type", [], "any", false, false, false, 199);
        yield "\">
    <meta property=\"og:title\" content=\"";
        // line 200
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 200, $this->source); })()), "title", [], "any", false, false, false, 200);
        yield "\">
    <meta property=\"og:description\" content=\"";
        // line 201
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 201, $this->source); })()), "description", [], "any", false, false, false, 201);
        yield "\">
    <meta property=\"og:url\" content=\"";
        // line 202
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 202, $this->source); })()), "url", [], "any", false, false, false, 202);
        yield "\">";
        // line 203
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["opengraph"] ?? null), "image", [], "any", true, true, false, 203)) {
            yield "
    <meta property=\"og:image\" content=\"";
            // line 204
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 204, $this->source); })()), "image", [], "any", false, false, false, 204), ["canonical" => true]);
            yield "\">
    <meta property=\"og:image:type\" content=\"";
            // line 205
            yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 205, $this->source); })()), "image", [], "any", false, false, false, 205), "subtype", [], "any", false, false, false, 205);
            yield "\">
    <meta property=\"og:image:width\" content=\"";
            // line 206
            yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 206, $this->source); })()), "image", [], "any", false, false, false, 206), "width", [], "any", false, false, false, 206);
            yield "\">
    <meta property=\"og:image:height\" content=\"";
            // line 207
            yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 207, $this->source); })()), "image", [], "any", false, false, false, 207), "height", [], "any", false, false, false, 207);
            yield "\">
    <meta property=\"og:image:alt\" content=\"";
            // line 208
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 208, $this->source); })()), "title", [], "any", false, false, false, 208);
            yield "\">";
        }
        // line 210
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["opengraph"] ?? null), "video", [], "any", true, true, false, 210)) {
            yield "
    <meta property=\"og:video\" content=\"";
            // line 211
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 211, $this->source); })()), "video", [], "any", false, false, false, 211), ["canonical" => true]);
            yield "\">
    <meta property=\"og:video:url\" content=\"";
            // line 212
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 212, $this->source); })()), "video", [], "any", false, false, false, 212), ["canonical" => true]);
            yield "\">
    <meta property=\"og:video:secure_url\" content=\"";
            // line 213
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 213, $this->source); })()), "video", [], "any", false, false, false, 213), ["canonical" => true]);
            yield "\">
    <meta property=\"og:video:type\" content=\"";
            // line 214
            yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 214, $this->source); })()), "video", [], "any", false, false, false, 214), "subtype", [], "any", false, false, false, 214);
            yield "\">
    <meta property=\"og:video:width\" content=\"";
            // line 215
            yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 215, $this->source); })()), "video", [], "any", false, false, false, 215), "video", [], "any", false, false, false, 215), "width", [], "any", false, false, false, 215);
            yield "\">
    <meta property=\"og:video:height\" content=\"";
            // line 216
            yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 216, $this->source); })()), "video", [], "any", false, false, false, 216), "video", [], "any", false, false, false, 216), "height", [], "any", false, false, false, 216);
            yield "\">";
        }
        // line 219
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 219, $this->source); })()), "id", [], "any", false, false, false, 219)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <meta property=\"fb:profile_id\" content=\"";
            // line 220
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 220, $this->source); })()), "id", [], "any", false, false, false, 220);
            yield "\">";
        }
        // line 222
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 222, $this->source); })()), "firstname", [], "any", false, false, false, 222)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <meta property=\"profile:first_name\" content=\"";
            // line 223
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 223, $this->source); })()), "firstname", [], "any", false, false, false, 223);
            yield "\">";
        }
        // line 225
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 225, $this->source); })()), "lastname", [], "any", false, false, false, 225)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <meta property=\"profile:last_name\" content=\"";
            // line 226
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 226, $this->source); })()), "lastname", [], "any", false, false, false, 226);
            yield "\">";
        }
        // line 228
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 228, $this->source); })()), "username", [], "any", false, false, false, 228)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <meta property=\"profile:username\" content=\"";
            // line 229
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["facebook"]) || array_key_exists("facebook", $context) ? $context["facebook"] : (function () { throw new RuntimeError('Variable "facebook" does not exist.', 229, $this->source); })()), "username", [], "any", false, false, false, 229);
            yield "\">";
        }
        // line 231
        yield "
    <meta name=\"twitter:title\" content=\"";
        // line 232
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 232, $this->source); })()), "title", [], "any", false, false, false, 232);
        yield "\">
    <meta name=\"twitter:description\" content=\"";
        // line 233
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 233, $this->source); })()), "description", [], "any", false, false, false, 233);
        yield "\">";
        // line 234
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["opengraph"] ?? null), "image", [], "any", true, true, false, 234) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 234, $this->source); })()), "image", [], "any", false, false, false, 234), "width", [], "any", false, false, false, 234) > 500))) {
            yield "
    <meta name=\"twitter:image\" content=\"";
            // line 235
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 235, $this->source); })()), "image", [], "any", false, false, false, 235), ["canonical" => true]);
            yield "\">
    <meta name=\"twitter:image:alt\" content=\"";
            // line 236
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 236, $this->source); })()), "title", [], "any", false, false, false, 236);
            yield "\">";
            // line 237
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["opengraph"] ?? null), "video", [], "any", true, true, false, 237)) {
                yield "
    <meta name=\"twitter:card\" content=\"player\">
    <meta name=\"twitter:player\" content=\"";
                // line 239
                yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 239, $this->source); })()), ["canonical" => true, "format" => "iframe"]);
                yield "\">
    <meta name=\"twitter:player:width\" content=\"";
                // line 240
                yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 240, $this->source); })()), "video", [], "any", false, false, false, 240), "video", [], "any", false, false, false, 240), "width", [], "any", false, false, false, 240);
                yield "\">
    <meta name=\"twitter:player:height\" content=\"";
                // line 241
                yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 241, $this->source); })()), "video", [], "any", false, false, false, 241), "video", [], "any", false, false, false, 241), "height", [], "any", false, false, false, 241);
                yield "\">";
            } else {
                // line 242
                yield "
    <meta name=\"twitter:card\" content=\"summary_large_image\">";
            }
        } else {
            // line 245
            yield "
    <meta name=\"twitter:card\" content=\"summary\">";
        }
        // line 248
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["twitter"]) || array_key_exists("twitter", $context) ? $context["twitter"] : (function () { throw new RuntimeError('Variable "twitter" does not exist.', 248, $this->source); })()), "site", [], "any", false, false, false, 248)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <meta name=\"twitter:site\" content=\"@";
            // line 249
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["twitter"]) || array_key_exists("twitter", $context) ? $context["twitter"] : (function () { throw new RuntimeError('Variable "twitter" does not exist.', 249, $this->source); })()), "site", [], "any", false, false, false, 249);
            yield "\">";
        }
        // line 251
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["twitter"]) || array_key_exists("twitter", $context) ? $context["twitter"] : (function () { throw new RuntimeError('Variable "twitter" does not exist.', 251, $this->source); })()), "creator", [], "any", false, false, false, 251)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <meta name=\"twitter:creator\" content=\"@";
            // line 252
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["twitter"]) || array_key_exists("twitter", $context) ? $context["twitter"] : (function () { throw new RuntimeError('Variable "twitter" does not exist.', 252, $this->source); })()), "creator", [], "any", false, false, false, 252);
            yield "\">";
        }
        // line 255
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["mastodon"]) || array_key_exists("mastodon", $context) ? $context["mastodon"] : (function () { throw new RuntimeError('Variable "mastodon" does not exist.', 255, $this->source); })()), "creator", [], "any", false, false, false, 255)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <meta name=\"fediverse:creator\" content=\"";
            // line 256
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["mastodon"]) || array_key_exists("mastodon", $context) ? $context["mastodon"] : (function () { throw new RuntimeError('Variable "mastodon" does not exist.', 256, $this->source); })()), "creator", [], "any", false, false, false, 256);
            yield "\">";
        }
        // line 259
        yield Twig\Extension\CoreExtension::include($this->env, $context, "partials/jsonld.js.twig", ["author" => (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 259, $this->source); })()), "favicon_asset" => ((array_key_exists("favicon_asset", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["favicon_asset"]) || array_key_exists("favicon_asset", $context) ? $context["favicon_asset"] : (function () { throw new RuntimeError('Variable "favicon_asset" does not exist.', 259, $this->source); })()))) : (""))]);
        yield from [];
    }

    // line 131
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield (isset($context["title_html"]) || array_key_exists("title_html", $context) ? $context["title_html"] : (function () { throw new RuntimeError('Variable "title_html" does not exist.', 131, $this->source); })());
        yield from [];
    }

    // line 132
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_description(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield (isset($context["description"]) || array_key_exists("description", $context) ? $context["description"] : (function () { throw new RuntimeError('Variable "description" does not exist.', 132, $this->source); })());
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/metatags.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  596 => 132,  585 => 131,  580 => 259,  576 => 256,  572 => 255,  568 => 252,  564 => 251,  560 => 249,  556 => 248,  552 => 245,  547 => 242,  543 => 241,  539 => 240,  535 => 239,  530 => 237,  527 => 236,  523 => 235,  519 => 234,  516 => 233,  512 => 232,  509 => 231,  505 => 229,  501 => 228,  497 => 226,  493 => 225,  489 => 223,  485 => 222,  481 => 220,  477 => 219,  473 => 216,  469 => 215,  465 => 214,  461 => 213,  457 => 212,  453 => 211,  449 => 210,  445 => 208,  441 => 207,  437 => 206,  433 => 205,  429 => 204,  425 => 203,  422 => 202,  418 => 201,  414 => 200,  410 => 199,  406 => 198,  402 => 197,  399 => 196,  392 => 194,  386 => 193,  380 => 190,  376 => 189,  374 => 187,  372 => 185,  370 => 184,  366 => 181,  363 => 180,  359 => 179,  355 => 178,  351 => 176,  347 => 175,  344 => 174,  340 => 173,  336 => 170,  332 => 169,  328 => 167,  324 => 166,  299 => 159,  293 => 158,  289 => 157,  287 => 156,  285 => 155,  281 => 152,  277 => 151,  275 => 150,  271 => 147,  267 => 146,  263 => 145,  261 => 144,  259 => 142,  256 => 141,  253 => 139,  250 => 138,  246 => 137,  242 => 136,  238 => 134,  234 => 133,  231 => 132,  227 => 131,  224 => 130,  213 => 129,  209 => 126,  206 => 124,  204 => 123,  202 => 122,  200 => 119,  196 => 115,  193 => 113,  191 => 112,  189 => 111,  187 => 107,  184 => 104,  182 => 103,  180 => 100,  179 => 99,  178 => 97,  175 => 94,  173 => 93,  171 => 92,  169 => 91,  166 => 89,  164 => 88,  161 => 86,  159 => 85,  156 => 83,  153 => 81,  150 => 79,  148 => 78,  146 => 77,  144 => 75,  143 => 73,  142 => 71,  141 => 70,  140 => 69,  137 => 66,  135 => 65,  132 => 62,  130 => 61,  127 => 54,  125 => 53,  122 => 50,  120 => 49,  118 => 48,  114 => 44,  112 => 43,  109 => 41,  107 => 40,  105 => 39,  102 => 37,  100 => 36,  98 => 34,  96 => 32,  90 => 26,  88 => 25,  86 => 24,  84 => 23,  82 => 22,  80 => 21,  76 => 18,  74 => 17,  72 => 16,  70 => 15,  68 => 14,  66 => 13,  63 => 11,  61 => 10,  59 => 9,  57 => 8,  55 => 7,  53 => 6,  51 => 5,  49 => 4,  47 => 3,  45 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "partials/metatags.html.twig", "C:\\Users\\jourd\\Desktop\\Git-Hub-Projects\\scotia-static-cecil\\vendor\\cecil\\cecil\\resources\\layouts\\partials\\metatags.html.twig");
    }
}
