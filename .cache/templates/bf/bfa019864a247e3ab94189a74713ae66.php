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

/* _default\sitemap.xml.twig */
class __TwigTemplate_e63dbb1a3ebf9c18272b9028d347654d extends Template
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
        yield "<?xml version=\"1.0\" encoding=\"utf-8\" standalone=\"yes\" ?>
<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\"
  xmlns:xhtml=\"http://www.w3.org/1999/xhtml\">";
        // line 4
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable($this->extensions['Cecil\Renderer\Extension\Core']->sortByDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 4, $this->source); })()), "pages", [], "any", false, false, false, 4), "showable", [], "any", false, false, false, 4)));
        foreach ($context['_seq'] as $context["_key"] => $context["page"]) {
            yield "
  <url>
    <loc>";
            // line 6
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, $context["page"], ["canonical" => true]);
            yield "</loc>
    <lastmod>";
            // line 7
            yield $this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["page"], "date", [], "any", false, false, false, 7), "Y-m-d");
            yield "</lastmod>
    <changefreq>";
            // line 8
            yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["page"], "sitemap", [], "any", false, true, false, 8), "changefreq", [], "any", true, true, false, 8)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["page"], "sitemap", [], "any", false, false, false, 8), "changefreq", [], "any", false, false, false, 8), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 8, $this->source); })()), "pages", [], "any", false, false, false, 8), "default", [], "any", false, false, false, 8), "sitemap", [], "any", false, false, false, 8), "changefreq", [], "any", false, false, false, 8))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 8, $this->source); })()), "pages", [], "any", false, false, false, 8), "default", [], "any", false, false, false, 8), "sitemap", [], "any", false, false, false, 8), "changefreq", [], "any", false, false, false, 8)));
            yield "</changefreq>
    <priority>";
            // line 9
            yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["page"], "sitemap", [], "any", false, true, false, 9), "priority", [], "any", true, true, false, 9)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["page"], "sitemap", [], "any", false, false, false, 9), "priority", [], "any", false, false, false, 9), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 9, $this->source); })()), "pages", [], "any", false, false, false, 9), "default", [], "any", false, false, false, 9), "sitemap", [], "any", false, false, false, 9), "priority", [], "any", false, false, false, 9))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 9, $this->source); })()), "pages", [], "any", false, false, false, 9), "default", [], "any", false, false, false, 9), "sitemap", [], "any", false, false, false, 9), "priority", [], "any", false, false, false, 9)));
            yield "</priority>";
            // line 10
            if (((Twig\Extension\CoreExtension::length($this->env->getCharset(), ((CoreExtension::getAttribute($this->env, $this->source, $context["page"], "translations", [], "any", true, true, false, 10)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["page"], "translations", [], "any", false, false, false, 10), [])) : ([]))) >= 1) && CoreExtension::getAttribute($this->env, $this->source, $context["page"], "language", [], "any", true, true, false, 10))) {
                // line 11
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["page"], "translations", [], "any", false, false, false, 11));
                foreach ($context['_seq'] as $context["_key"] => $context["alternate"]) {
                    yield "
    <xhtml:link rel=\"alternate\" hreflang=\"";
                    // line 12
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["alternate"], "language", [], "any", false, false, false, 12);
                    yield "\" href=\"";
                    yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, $context["alternate"], ["canonical" => true]);
                    yield "\" />";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['alternate'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 13
                yield "
    <xhtml:link rel=\"alternate\" hreflang=\"";
                // line 14
                yield CoreExtension::getAttribute($this->env, $this->source, $context["page"], "language", [], "any", false, false, false, 14);
                yield "\" href=\"";
                yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, $context["page"], ["canonical" => true]);
                yield "\" />";
            }
            // line 15
            yield "
  </url>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['page'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 17
        yield "
</urlset>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "_default\\sitemap.xml.twig";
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
        return array (  101 => 17,  94 => 15,  88 => 14,  85 => 13,  76 => 12,  70 => 11,  68 => 10,  65 => 9,  61 => 8,  57 => 7,  53 => 6,  46 => 4,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "_default\\sitemap.xml.twig", "C:\\Users\\jourd\\Desktop\\Git-Hub-Projects\\scotia-static-cecil\\vendor\\cecil\\cecil\\resources\\layouts\\_default\\sitemap.xml.twig");
    }
}
