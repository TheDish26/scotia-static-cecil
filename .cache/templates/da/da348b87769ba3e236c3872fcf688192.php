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

/* _default\index.html.twig */
class __TwigTemplate_8f2e72eb5e7758e071bc62b4415fe9d9 extends Template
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

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->load(["page.html.twig", "_default/page.html.twig"], 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "
        <div class=\"flex flex-col w-full xl:w-2/5 justify-center lg:items-start overflow-y-hidden\">
          <h1 id=\"baseline\" class=\"leading-tight text-center md:text-left slide-in-bottom-h1\">";
        // line 6
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 6, $this->source); })()), "baseline", [], "any", false, false, false, 6);
        yield "</h1>
          <div id=\"content\" class=\"leading-normal text-base md:text-2xl mb-8 text-center md:text-left slide-in-bottom-subtitle\">";
        // line 7
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 7, $this->source); })()), "content", [], "any", false, false, false, 7);
        yield "</div>
          <div id=\"buttons\" class=\"flex w-full justify-center md:justify-start fade-in\">";
        // line 9
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 9, $this->source); })()), "applanding", [], "any", false, false, false, 9), "buttons", [], "any", false, false, false, 9));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["button"]) {
            yield "
            <a href=\"";
            // line 10
            yield CoreExtension::getAttribute($this->env, $this->source, $context["button"], "url", [], "any", false, false, false, 10);
            yield "\">";
            // line 11
            $context["class"] = "md:h-12 w-full bounce-top-icons";
            // line 12
            if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 12)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 13
                $context["class"] = ((isset($context["class"]) || array_key_exists("class", $context) ? $context["class"] : (function () { throw new RuntimeError('Variable "class" does not exist.', 13, $this->source); })()) . " pr-4");
            }
            // line 14
            yield "
              ";
            // line 15
            yield $this->extensions['Cecil\Renderer\Extension\Core']->html($context, $this->extensions['Cecil\Renderer\Extension\Core']->asset(CoreExtension::getAttribute($this->env, $this->source, $context["button"], "image", [], "any", false, false, false, 15)), ["class" => (isset($context["class"]) || array_key_exists("class", $context) ? $context["class"] : (function () { throw new RuntimeError('Variable "class" does not exist.', 15, $this->source); })()), "alt" => (CoreExtension::getAttribute($this->env, $this->source, $context["button"], "name", [], "any", false, false, false, 15) . " button")]);
            yield "
            </a>";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['button'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 17
        yield "
          </div>
          <ul id=\"links\" class=\"fade-in\">";
        // line 20
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(["source", "documentation", "demo"]);
        foreach ($context['_seq'] as $context["_key"] => $context["link"]) {
            // line 21
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 21), $context["link"], [], "any", true, true, false, 21)) {
                yield "
            <li class=\"flex items-center mt-2 justify-center md:justify-start\">
              <svg xmlns=\"http://www.w3.org/2000/svg\" class=\"h-5 w-5\" viewbox=\"0 0 20 20\" fill=\"currentColor\">
                <path fill-rule=\"evenodd\" d=\"M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z\" clip-rule=\"evenodd\"/>
              </svg>
              <a href=\"";
                // line 26
                yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 26, $this->source); })()), "applanding", [], "any", false, false, false, 26), $context["link"], [], "any", false, false, false, 26);
                yield "\" class=\"font-medium\">";
                yield $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans($context["link"]);
                yield "</a>
            </li>";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['link'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 29
        yield "
          </ul>
        </div>";
        // line 32
        yield "
        <div class=\"w-full xl:w-3/5 py-6 xl:py-0 overflow-y-hidden\">";
        // line 34
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 34), "demo", [], "any", true, true, false, 34)) {
            yield "
          <a href=\"";
            // line 35
            yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 35, $this->source); })()), "applanding", [], "any", false, false, false, 35), "demo", [], "any", false, false, false, 35);
            yield "\" title=\"";
            yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Go to the demo", [], "messages");
            yield "\">";
        }
        // line 37
        $context["img_class"] = "w-5/6 mx-auto lg:mr-0 slide-in-bottom";
        // line 38
        $context["img_sizes"] = $this->extensions['Cecil\Renderer\Extension\Core']->imageSizes((isset($context["img_class"]) || array_key_exists("img_class", $context) ? $context["img_class"] : (function () { throw new RuntimeError('Variable "img_class" does not exist.', 38, $this->source); })()));
        // line 39
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 39), "screenshot", [], "any", false, true, false, 39), "mobile", [], "any", true, true, false, 39) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 39), "screenshot", [], "any", false, true, false, 39), "mobile", [], "any", false, true, false, 39), "light", [], "any", true, true, false, 39))) {
            // line 40
            $context["screenshot_mobile"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 40), "screenshot", [], "any", false, true, false, 40), "mobile", [], "any", false, true, false, 40), "light", [], "any", true, true, false, 40)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 40, $this->source); })()), "applanding", [], "any", false, false, false, 40), "screenshot", [], "any", false, false, false, 40), "mobile", [], "any", false, false, false, 40), "light", [], "any", false, false, false, 40), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 40, $this->source); })()), "applanding", [], "any", false, false, false, 40), "screenshot", [], "any", false, false, false, 40), "mobile", [], "any", false, false, false, 40))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 40, $this->source); })()), "applanding", [], "any", false, false, false, 40), "screenshot", [], "any", false, false, false, 40), "mobile", [], "any", false, false, false, 40))));
            // line 41
            $context["screenshot_mobile_dark"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 41), "screenshot", [], "any", false, true, false, 41), "mobile", [], "any", false, true, false, 41), "dark", [], "any", true, true, false, 41)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 41, $this->source); })()), "applanding", [], "any", false, false, false, 41), "screenshot", [], "any", false, false, false, 41), "mobile", [], "any", false, false, false, 41), "dark", [], "any", false, false, false, 41), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 41), "screenshot", [], "any", false, true, false, 41), "mobile", [], "any", false, true, false, 41), "light", [], "any", true, true, false, 41)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 41, $this->source); })()), "applanding", [], "any", false, false, false, 41), "screenshot", [], "any", false, false, false, 41), "mobile", [], "any", false, false, false, 41), "light", [], "any", false, false, false, 41), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 41, $this->source); })()), "applanding", [], "any", false, false, false, 41), "screenshot", [], "any", false, false, false, 41), "mobile", [], "any", false, false, false, 41))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 41, $this->source); })()), "applanding", [], "any", false, false, false, 41), "screenshot", [], "any", false, false, false, 41), "mobile", [], "any", false, false, false, 41))))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 41), "screenshot", [], "any", false, true, false, 41), "mobile", [], "any", false, true, false, 41), "light", [], "any", true, true, false, 41)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 41, $this->source); })()), "applanding", [], "any", false, false, false, 41), "screenshot", [], "any", false, false, false, 41), "mobile", [], "any", false, false, false, 41), "light", [], "any", false, false, false, 41), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 41, $this->source); })()), "applanding", [], "any", false, false, false, 41), "screenshot", [], "any", false, false, false, 41), "mobile", [], "any", false, false, false, 41))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 41, $this->source); })()), "applanding", [], "any", false, false, false, 41), "screenshot", [], "any", false, false, false, 41), "mobile", [], "any", false, false, false, 41))))));
            yield "
            <picture class=\"md:hidden\">
              <source media=\"(prefers-color-scheme: dark)\" type=\"image/webp\" srcset=\"";
            // line 43
            yield $this->extensions['Cecil\Renderer\Extension\Core']->imageSrcset($this->extensions['Cecil\Renderer\Extension\Core']->webp((isset($context["screenshot_mobile_dark"]) || array_key_exists("screenshot_mobile_dark", $context) ? $context["screenshot_mobile_dark"] : (function () { throw new RuntimeError('Variable "screenshot_mobile_dark" does not exist.', 43, $this->source); })())));
            yield "\" sizes=\"";
            yield (isset($context["img_sizes"]) || array_key_exists("img_sizes", $context) ? $context["img_sizes"] : (function () { throw new RuntimeError('Variable "img_sizes" does not exist.', 43, $this->source); })());
            yield "\">
              <source media=\"(prefers-color-scheme: dark)\" srcset=\"";
            // line 44
            yield $this->extensions['Cecil\Renderer\Extension\Core']->imageSrcset((isset($context["screenshot_mobile_dark"]) || array_key_exists("screenshot_mobile_dark", $context) ? $context["screenshot_mobile_dark"] : (function () { throw new RuntimeError('Variable "screenshot_mobile_dark" does not exist.', 44, $this->source); })()));
            yield "\" sizes=\"";
            yield (isset($context["img_sizes"]) || array_key_exists("img_sizes", $context) ? $context["img_sizes"] : (function () { throw new RuntimeError('Variable "img_sizes" does not exist.', 44, $this->source); })());
            yield "\">
              <source type=\"image/webp\" srcset=\"";
            // line 45
            yield $this->extensions['Cecil\Renderer\Extension\Core']->imageSrcset($this->extensions['Cecil\Renderer\Extension\Core']->webp((isset($context["screenshot_mobile"]) || array_key_exists("screenshot_mobile", $context) ? $context["screenshot_mobile"] : (function () { throw new RuntimeError('Variable "screenshot_mobile" does not exist.', 45, $this->source); })())));
            yield "\" sizes=\"";
            yield (isset($context["img_sizes"]) || array_key_exists("img_sizes", $context) ? $context["img_sizes"] : (function () { throw new RuntimeError('Variable "img_sizes" does not exist.', 45, $this->source); })());
            yield "\">
              <img src=\"";
            // line 46
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["screenshot_mobile"]) || array_key_exists("screenshot_mobile", $context) ? $context["screenshot_mobile"] : (function () { throw new RuntimeError('Variable "screenshot_mobile" does not exist.', 46, $this->source); })()));
            yield "\" width=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["screenshot_mobile"]) || array_key_exists("screenshot_mobile", $context) ? $context["screenshot_mobile"] : (function () { throw new RuntimeError('Variable "screenshot_mobile" does not exist.', 46, $this->source); })()), "width", [], "any", false, false, false, 46);
            yield "\" height=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["screenshot_mobile"]) || array_key_exists("screenshot_mobile", $context) ? $context["screenshot_mobile"] : (function () { throw new RuntimeError('Variable "screenshot_mobile" does not exist.', 46, $this->source); })()), "height", [], "any", false, false, false, 46);
            yield "\" alt=\"";
            yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Screenshot", [], "messages");
            yield "\" class=\"";
            yield (isset($context["img_class"]) || array_key_exists("img_class", $context) ? $context["img_class"] : (function () { throw new RuntimeError('Variable "img_class" does not exist.', 46, $this->source); })());
            yield "\" srcset=\"";
            yield $this->extensions['Cecil\Renderer\Extension\Core']->imageSrcset((isset($context["screenshot_mobile"]) || array_key_exists("screenshot_mobile", $context) ? $context["screenshot_mobile"] : (function () { throw new RuntimeError('Variable "screenshot_mobile" does not exist.', 46, $this->source); })()));
            yield "\" sizes=\"";
            yield (isset($context["img_sizes"]) || array_key_exists("img_sizes", $context) ? $context["img_sizes"] : (function () { throw new RuntimeError('Variable "img_sizes" does not exist.', 46, $this->source); })());
            yield "\">
            </picture>";
        }
        // line 49
        $context["screenshot_desktop"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 49), "screenshot", [], "any", false, true, false, 49), "desktop", [], "any", false, true, false, 49), "light", [], "any", true, true, false, 49)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 49, $this->source); })()), "applanding", [], "any", false, false, false, 49), "screenshot", [], "any", false, false, false, 49), "desktop", [], "any", false, false, false, 49), "light", [], "any", false, false, false, 49), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 49), "screenshot", [], "any", false, true, false, 49), "desktop", [], "any", true, true, false, 49)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 49, $this->source); })()), "applanding", [], "any", false, false, false, 49), "screenshot", [], "any", false, false, false, 49), "desktop", [], "any", false, false, false, 49), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 49, $this->source); })()), "applanding", [], "any", false, false, false, 49), "screenshot", [], "any", false, false, false, 49))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 49, $this->source); })()), "applanding", [], "any", false, false, false, 49), "screenshot", [], "any", false, false, false, 49))))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 49), "screenshot", [], "any", false, true, false, 49), "desktop", [], "any", true, true, false, 49)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 49, $this->source); })()), "applanding", [], "any", false, false, false, 49), "screenshot", [], "any", false, false, false, 49), "desktop", [], "any", false, false, false, 49), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 49, $this->source); })()), "applanding", [], "any", false, false, false, 49), "screenshot", [], "any", false, false, false, 49))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 49, $this->source); })()), "applanding", [], "any", false, false, false, 49), "screenshot", [], "any", false, false, false, 49))))));
        // line 50
        $context["screenshot_desktop_dark"] = $this->extensions['Cecil\Renderer\Extension\Core']->asset(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 50), "screenshot", [], "any", false, true, false, 50), "desktop", [], "any", false, true, false, 50), "dark", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50), "desktop", [], "any", false, false, false, 50), "dark", [], "any", false, false, false, 50), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 50), "screenshot", [], "any", false, true, false, 50), "desktop", [], "any", false, true, false, 50), "light", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50), "desktop", [], "any", false, false, false, 50), "light", [], "any", false, false, false, 50), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 50), "screenshot", [], "any", false, true, false, 50), "desktop", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50), "desktop", [], "any", false, false, false, 50), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50))))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 50), "screenshot", [], "any", false, true, false, 50), "desktop", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50), "desktop", [], "any", false, false, false, 50), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50))))))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 50), "screenshot", [], "any", false, true, false, 50), "desktop", [], "any", false, true, false, 50), "light", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50), "desktop", [], "any", false, false, false, 50), "light", [], "any", false, false, false, 50), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 50), "screenshot", [], "any", false, true, false, 50), "desktop", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50), "desktop", [], "any", false, false, false, 50), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50))))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 50), "screenshot", [], "any", false, true, false, 50), "desktop", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50), "desktop", [], "any", false, false, false, 50), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 50, $this->source); })()), "applanding", [], "any", false, false, false, 50), "screenshot", [], "any", false, false, false, 50))))))));
        yield "
            <picture class=\"";
        // line 51
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 51), "screenshot", [], "any", false, true, false, 51), "mobile", [], "any", true, true, false, 51) || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 51), "screenshot", [], "any", false, true, false, 51), "mobile", [], "any", false, true, false, 51), "light", [], "any", true, true, false, 51))) {
            yield "hidden ";
        }
        yield "md:block\">
              <source media=\"(prefers-color-scheme: dark)\" type=\"image/webp\" srcset=\"";
        // line 52
        yield $this->extensions['Cecil\Renderer\Extension\Core']->imageSrcset($this->extensions['Cecil\Renderer\Extension\Core']->webp((isset($context["screenshot_desktop_dark"]) || array_key_exists("screenshot_desktop_dark", $context) ? $context["screenshot_desktop_dark"] : (function () { throw new RuntimeError('Variable "screenshot_desktop_dark" does not exist.', 52, $this->source); })())));
        yield "\" sizes=\"";
        yield (isset($context["img_sizes"]) || array_key_exists("img_sizes", $context) ? $context["img_sizes"] : (function () { throw new RuntimeError('Variable "img_sizes" does not exist.', 52, $this->source); })());
        yield "\">
              <source media=\"(prefers-color-scheme: dark)\" srcset=\"";
        // line 53
        yield $this->extensions['Cecil\Renderer\Extension\Core']->imageSrcset((isset($context["screenshot_desktop_dark"]) || array_key_exists("screenshot_desktop_dark", $context) ? $context["screenshot_desktop_dark"] : (function () { throw new RuntimeError('Variable "screenshot_desktop_dark" does not exist.', 53, $this->source); })()));
        yield "\" sizes=\"";
        yield (isset($context["img_sizes"]) || array_key_exists("img_sizes", $context) ? $context["img_sizes"] : (function () { throw new RuntimeError('Variable "img_sizes" does not exist.', 53, $this->source); })());
        yield "\">
              <source type=\"image/webp\" srcset=\"";
        // line 54
        yield $this->extensions['Cecil\Renderer\Extension\Core']->imageSrcset($this->extensions['Cecil\Renderer\Extension\Core']->webp((isset($context["screenshot_desktop"]) || array_key_exists("screenshot_desktop", $context) ? $context["screenshot_desktop"] : (function () { throw new RuntimeError('Variable "screenshot_desktop" does not exist.', 54, $this->source); })())));
        yield "\" sizes=\"";
        yield (isset($context["img_sizes"]) || array_key_exists("img_sizes", $context) ? $context["img_sizes"] : (function () { throw new RuntimeError('Variable "img_sizes" does not exist.', 54, $this->source); })());
        yield "\">
              <img src=\"";
        // line 55
        yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["screenshot_desktop"]) || array_key_exists("screenshot_desktop", $context) ? $context["screenshot_desktop"] : (function () { throw new RuntimeError('Variable "screenshot_desktop" does not exist.', 55, $this->source); })()));
        yield "\" width=\"";
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["screenshot_desktop"]) || array_key_exists("screenshot_desktop", $context) ? $context["screenshot_desktop"] : (function () { throw new RuntimeError('Variable "screenshot_desktop" does not exist.', 55, $this->source); })()), "width", [], "any", false, false, false, 55);
        yield "\" height=\"";
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["screenshot_desktop"]) || array_key_exists("screenshot_desktop", $context) ? $context["screenshot_desktop"] : (function () { throw new RuntimeError('Variable "screenshot_desktop" does not exist.', 55, $this->source); })()), "height", [], "any", false, false, false, 55);
        yield "\" alt=\"";
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Screenshot", [], "messages");
        yield "\" class=\"";
        yield (isset($context["img_class"]) || array_key_exists("img_class", $context) ? $context["img_class"] : (function () { throw new RuntimeError('Variable "img_class" does not exist.', 55, $this->source); })());
        yield "\" srcset=\"";
        yield $this->extensions['Cecil\Renderer\Extension\Core']->imageSrcset((isset($context["screenshot_desktop"]) || array_key_exists("screenshot_desktop", $context) ? $context["screenshot_desktop"] : (function () { throw new RuntimeError('Variable "screenshot_desktop" does not exist.', 55, $this->source); })()));
        yield "\" sizes=\"";
        yield (isset($context["img_sizes"]) || array_key_exists("img_sizes", $context) ? $context["img_sizes"] : (function () { throw new RuntimeError('Variable "img_sizes" does not exist.', 55, $this->source); })());
        yield "\">
            </picture>";
        // line 57
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 57), "demo", [], "any", true, true, false, 57)) {
            yield "
          </a>";
        }
        // line 59
        yield "
        </div>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "_default\\index.html.twig";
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
        return array (  260 => 59,  255 => 57,  239 => 55,  233 => 54,  227 => 53,  221 => 52,  215 => 51,  211 => 50,  209 => 49,  192 => 46,  186 => 45,  180 => 44,  174 => 43,  169 => 41,  167 => 40,  165 => 39,  163 => 38,  161 => 37,  155 => 35,  151 => 34,  148 => 32,  144 => 29,  133 => 26,  125 => 21,  121 => 20,  117 => 17,  101 => 15,  98 => 14,  95 => 13,  93 => 12,  91 => 11,  88 => 10,  69 => 9,  65 => 7,  61 => 6,  57 => 4,  50 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "_default\\index.html.twig", "C:\\Users\\jourd\\Desktop\\Git-Hub-Projects\\scotia-static-cecil\\themes\\applanding\\layouts\\_default\\index.html.twig");
    }
}
