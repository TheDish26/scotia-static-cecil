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

/* _default\robots.txt.twig */
class __TwigTemplate_4a1751fe563bd17a2ffed62d85637252 extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "User-agent: *
Allow: /
";
        // line 5
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 5, $this->source); })()), "allpages", [], "any", false, false, false, 5), function ($__p__) use ($context, $macros) { $context["p"] = $__p__; return (CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "redirect", [], "any", true, true, false, 5) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["p"]) || array_key_exists("p", $context) ? $context["p"] : (function () { throw new RuntimeError('Variable "p" does not exist.', 5, $this->source); })()), "type", [], "any", false, false, false, 5) == "page")); }));
        foreach ($context['_seq'] as $context["_key"] => $context["redirect"]) {
            // line 6
            yield "Disallow: ";
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, $context["redirect"], ["canonical" => false]);
            yield "
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['redirect'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 9
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "pages", [], "any", false, true, false, 9), 404, [], "any", true, true, false, 9)) {
            // line 10
            yield "Disallow: ";
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 10, $this->source); })()), "pages", [], "any", false, false, false, 10), 404, [], "any", false, false, false, 10), ["canonical" => false]);
            // line 11
            if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "pages", [], "any", false, true, false, 11), 404, [], "any", false, true, false, 11), "translations", [], "any", true, true, false, 11)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 11, $this->source); })()), "pages", [], "any", false, false, false, 11), 404, [], "any", false, false, false, 11), "translations", [], "any", false, false, false, 11), [])) : ([]))) > 0)) {
                // line 12
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 12, $this->source); })()), "pages", [], "any", false, false, false, 12), 404, [], "any", false, false, false, 12), "translations", [], "any", false, false, false, 12));
                foreach ($context['_seq'] as $context["_key"] => $context["translation"]) {
                    yield "
Disallow: ";
                    // line 13
                    yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, $context["translation"], ["canonical" => false]);
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['translation'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
            }
            // line 15
            yield "
";
        }
        // line 18
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "pages", [], "any", false, true, false, 18), "sitemap", [], "any", true, true, false, 18)) {
            // line 19
            yield "Sitemap: ";
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, "sitemap", ["canonical" => true]);
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "_default\\robots.txt.twig";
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
        return array (  85 => 19,  83 => 18,  79 => 15,  72 => 13,  66 => 12,  64 => 11,  61 => 10,  59 => 9,  50 => 6,  46 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "_default\\robots.txt.twig", "C:\\Users\\jourd\\Desktop\\Git-Hub-Projects\\scotia-static-cecil\\vendor\\cecil\\cecil\\resources\\layouts\\_default\\robots.txt.twig");
    }
}
