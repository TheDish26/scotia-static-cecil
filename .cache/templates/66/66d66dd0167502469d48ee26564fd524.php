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

/* _default/page.html.twig */
class __TwigTemplate_35a28b792e7b7333482a3f9d57f108b9 extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html lang=\"";
        // line 2
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 2, $this->source); })()), "language", [], "any", false, false, false, 2);
        yield "\">
  <head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <meta http-equiv=\"X-UA-Compatible\" content=\"ie=edge\">
";
        // line 7
        yield from $this->load("partials/metatags.html.twig", 7)->unwrap()->yield($context);
        yield "
    <style>";
        // line 9
        yield $this->extensions['Cecil\Renderer\Extension\Core']->inline($this->extensions['Cecil\Renderer\Extension\Core']->asset("styles.css"));
        // line 10
        yield "</style>
  </head>
  <body class=\"leading-normal tracking-normal text-slate-900 dark:text-slate-300 dark:bg-slate-900\">
    <div class=\"h-screen pb-14\">";
        // line 14
        yield "
      <div class=\"w-full container mx-auto p-6\">
        <div class=\"w-full flex items-center justify-between\">";
        // line 17
        yield "
          <a class=\"flex items-center no-underline hover:no-underline font-serif font-bold text-2xl lg:text-4xl\" href=\"";
        // line 18
        yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context);
        yield "\">
            ";
        // line 19
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 19, $this->source); })()), "title", [], "any", false, false, false, 19);
        yield "
          </a>";
        // line 21
        yield "
          <div class=\"flex w-1/4 justify-end content-center fade-in\">
            <a class=\"inline-block no-underline hover:text-slate-700 dark:hover:text-slate-100 hover:text-underline text-center h-10 p-2 md:h-auto md:p-4\" href=\"";
        // line 23
        yield CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 23, $this->source); })()), "applanding", [], "any", false, false, false, 23), "source", [], "any", false, false, false, 23);
        yield "\">
              <svg class=\"fill-current h-6\" xmlns=\"http://www.w3.org/2000/svg\" viewbox=\"0 0 16 16\" aria-labelledby=\"github\">
                <title id=\"github\" lang=\"";
        // line 25
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 25, $this->source); })()), "language", [], "any", false, false, false, 25);
        yield "\">GitHub</title>
                <path d=\"M8 0C3.58 0 0 3.58 0 8C0 11.54 2.29 14.53 5.47 15.59C5.87 15.66 6.02 15.42 6.02 15.21C6.02 15.02 6.01 14.39 6.01 13.72C4 14.09 3.48 13.23 3.32 12.78C3.23 12.55 2.84 11.84 2.5 11.65C2.22 11.5 1.82 11.13 2.49 11.12C3.12 11.11 3.57 11.7 3.72 11.94C4.44 13.15 5.59 12.81 6.05 12.6C6.12 12.08 6.33 11.73 6.56 11.53C4.78 11.33 2.92 10.64 2.92 7.58C2.92 6.71 3.23 5.99 3.74 5.43C3.66 5.23 3.38 4.41 3.82 3.31C3.82 3.31 4.49 3.1 6.02 4.13C6.66 3.95 7.34 3.86 8.02 3.86C8.7 3.86 9.38 3.95 10.02 4.13C11.55 3.09 12.22 3.31 12.22 3.31C12.66 4.41 12.38 5.23 12.3 5.43C12.81 5.99 13.12 6.7 13.12 7.58C13.12 10.65 11.25 11.33 9.47 11.53C9.76 11.78 10.01 12.26 10.01 13.01C10.01 14.08 10 14.94 10 15.21C10 15.42 10.15 15.67 10.55 15.59C13.71 14.53 16 11.53 16 8C16 3.58 12.42 0 8 0Z\"></path>
              </svg>
            </a>
          </div>
        </div>
      </div>";
        // line 32
        yield "
      <div class=\"container pt-16 md:pt-28 lg:pt-40 px-6 mx-auto flex flex-wrap flex-col md:flex-row items-start\">";
        // line 34
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 37
        yield "
        <div class=\"w-full pb-6 lg:pt-6 xl:pt-16 text-sm text-center md:text-left fade-in\">
          <a class=\"text-slate-700 dark:text-slate-300 no-underline hover:no-underline\" href=\"";
        // line 39
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["cecil"]) || array_key_exists("cecil", $context) ? $context["cecil"] : (function () { throw new RuntimeError('Variable "cecil" does not exist.', 39, $this->source); })()), "url", [], "any", false, false, false, 39);
        yield "\">";
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("Powered by %powered_by%", ["%powered_by%" => "Cecil"], "messages");
        yield "</a>
        </div>
      </div>
    </div>
  </body>
</html>
";
        yield from [];
    }

    // line 34
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "
        ";
        // line 35
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 35, $this->source); })()), "content", [], "any", false, false, false, 35);
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "_default/page.html.twig";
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
        return array (  130 => 35,  121 => 34,  107 => 39,  103 => 37,  101 => 34,  98 => 32,  89 => 25,  84 => 23,  80 => 21,  76 => 19,  72 => 18,  69 => 17,  65 => 14,  60 => 10,  58 => 9,  54 => 7,  46 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "_default/page.html.twig", "C:\\Users\\jourd\\Desktop\\Git-Hub-Projects\\scotia-static-cecil\\themes\\applanding\\layouts\\_default\\page.html.twig");
    }
}
