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
        return "_default/page.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("_default/page.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "<div class=\"landing-container\">
    <div class=\"hero-section\">
        <h1 class=\"text-4xl font-bold mb-4\">";
        // line 6
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 6, $this->source); })()), "title", [], "any", false, false, false, 6);
        yield "</h1>
        <p class=\"text-xl mb-8\">";
        // line 7
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 7, $this->source); })()), "baseline", [], "any", false, false, false, 7);
        yield "</p>
        
        <div class=\"buttons-grid grid grid-cols-2 gap-4\">
            ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 10, $this->source); })()), "applanding", [], "any", false, false, false, 10), "buttons", [], "any", false, false, false, 10));
        foreach ($context['_seq'] as $context["_key"] => $context["button"]) {
            // line 11
            yield "                <a href=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["button"], "url", [], "any", false, false, false, 11);
            yield "\" class=\"button-link flex items-center justify-center p-4 border rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800\">
                    ";
            // line 12
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["button"], "image", [], "any", true, true, false, 12) && CoreExtension::getAttribute($this->env, $this->source, $context["button"], "image", [], "any", false, false, false, 12))) {
                // line 13
                yield "                        <img src=\"";
                yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, $context["button"], "image", [], "any", false, false, false, 13));
                yield "\" alt=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["button"], "text", [], "any", false, false, false, 13);
                yield "\" class=\"h-6 w-6 mr-2\">
                    ";
            }
            // line 15
            yield "                    <span>";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["button"], "text", [], "any", false, false, false, 15);
            yield "</span>
                </a>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['button'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 18
        yield "        </div>
    </div>

    ";
        // line 21
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "applanding", [], "any", false, true, false, 21), "screenshot", [], "any", true, true, false, 21)) {
            // line 22
            yield "    <div class=\"screenshots-section mt-12\">
        <div class=\"desktop-screenshot\">
            <img src=\"";
            // line 24
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 24, $this->source); })()), "applanding", [], "any", false, false, false, 24), "screenshot", [], "any", false, false, false, 24), "desktop", [], "any", false, false, false, 24), "light", [], "any", false, false, false, 24));
            yield "\" 
                 alt=\"Desktop Screenshot\" 
                 class=\"block dark:hidden\">
            <img src=\"";
            // line 27
            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 27, $this->source); })()), "applanding", [], "any", false, false, false, 27), "screenshot", [], "any", false, false, false, 27), "desktop", [], "any", false, false, false, 27), "dark", [], "any", false, false, false, 27));
            yield "\" 
                 alt=\"Desktop Screenshot\" 
                 class=\"hidden dark:block\">
        </div>
    </div>
    ";
        }
        // line 33
        yield "</div>
";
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
        return array (  127 => 33,  118 => 27,  112 => 24,  108 => 22,  106 => 21,  101 => 18,  91 => 15,  83 => 13,  81 => 12,  76 => 11,  72 => 10,  66 => 7,  62 => 6,  58 => 4,  51 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "_default\\index.html.twig", "C:\\Users\\jourd\\Desktop\\Git-Hub-Projects\\scotia-static-cecil\\themes\\applanding\\layouts\\_default\\index.html.twig");
    }
}
