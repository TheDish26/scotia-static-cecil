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

/* partials/jsonld.js.twig */
class __TwigTemplate_1e85bc0446108c6c625df911593ca687 extends Template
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
        if ((($tmp = ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "metatags", [], "any", false, true, false, 1), "jsonld", [], "any", true, true, false, 1)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 1, $this->source); })()), "metatags", [], "any", false, false, false, 1), "jsonld", [], "any", false, false, false, 1), ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "metatags", [], "any", false, true, false, 1), "jsonld", [], "any", true, true, false, 1)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 1, $this->source); })()), "metatags", [], "any", false, false, false, 1), "jsonld", [], "any", false, false, false, 1), false)) : (false)))) : (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "metatags", [], "any", false, true, false, 1), "jsonld", [], "any", true, true, false, 1)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 1, $this->source); })()), "metatags", [], "any", false, false, false, 1), "jsonld", [], "any", false, false, false, 1), false)) : (false))))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "
    <script type=\"application/ld+json\">";
            // line 2
            $_v0 = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                yield "
      [";
                // line 4
                yield $this->env->getRuntime('Twig\Extra\Cache\CacheRuntime')->getCache()->get((("jsonld_website" . "__") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["cecil"]) || array_key_exists("cecil", $context) ? $context["cecil"] : (function () { throw new RuntimeError('Variable "cecil" does not exist.', 4, $this->source); })()), "version", [], "any", false, false, false, 4)), function (\Symfony\Contracts\Cache\ItemInterface $item) use ($context, $macros, $blocks) {
                    return \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                        // line 5
                        yield "
        {
          \"@context\": \"https://schema.org\",
          \"@type\": \"WebSite\",
          \"name\": \"";
                        // line 9
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 9, $this->source); })()), "title", [], "any", false, false, false, 9));
                        yield "\",
          \"description\": \"";
                        // line 10
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 10, $this->source); })()), "description", [], "any", false, false, false, 10));
                        yield "\",
          \"url\": \"";
                        // line 11
                        yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, "/", ["canonical" => true]);
                        yield "\"";
                        // line 12
                        if (CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "image", [], "any", true, true, false, 12)) {
                            yield ",
          \"image\": [\"";
                            // line 13
                            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, $this->extensions['Cecil\Renderer\Extension\Core']->asset(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 13, $this->source); })()), "image", [], "any", false, false, false, 13)), ["canonical" => true]);
                            yield "\"]";
                        }
                        // line 15
                        if ((($tmp = ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", true, true, false, 15)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 15, $this->source); })()), "social", [], "any", false, false, false, 15), ((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "social", [], "any", true, true, false, 15)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 15, $this->source); })()), "social", [], "any", false, false, false, 15))) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "social", [], "any", true, true, false, 15)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 15, $this->source); })()), "social", [], "any", false, false, false, 15))) : (""))))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield ",
          \"sameAs\": [";
                            // line 17
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::filter($this->env, ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "social", [], "any", true, true, false, 17)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 17, $this->source); })()), "social", [], "any", false, false, false, 17), CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 17, $this->source); })()), "social", [], "any", false, false, false, 17))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 17, $this->source); })()), "social", [], "any", false, false, false, 17))), function ($__v__) use ($context, $macros) { $context["v"] = $__v__; return CoreExtension::getAttribute($this->env, $this->source, ($context["v"] ?? null), "url", [], "array", true, true, false, 17); }));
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
                            foreach ($context['_seq'] as $context["_key"] => $context["social"]) {
                                yield "
            \"";
                                // line 18
                                yield CoreExtension::getAttribute($this->env, $this->source, $context["social"], "url", [], "any", false, false, false, 18);
                                yield "\"";
                                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 18)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                    yield ",";
                                }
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
                            unset($context['_seq'], $context['_key'], $context['social'], $context['_parent'], $context['loop']);
                            $context = array_intersect_key($context, $_parent) + $_parent;
                            // line 19
                            yield "
          ]";
                        }
                        // line 21
                        yield "
        }";
                        yield from [];
                    })());;
                })
;
                // line 25
                if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "menus", [], "any", false, true, false, 25), "main", [], "any", true, true, false, 25)) {
                    // line 26
                    yield $this->env->getRuntime('Twig\Extra\Cache\CacheRuntime')->getCache()->get(((("jsonld_navigation_" . $this->extensions['Cecil\Renderer\Extension\Core']->hash(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 26, $this->source); })()), "menus", [], "any", false, false, false, 26), "main", [], "any", false, false, false, 26))) . "__") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["cecil"]) || array_key_exists("cecil", $context) ? $context["cecil"] : (function () { throw new RuntimeError('Variable "cecil" does not exist.', 26, $this->source); })()), "version", [], "any", false, false, false, 26)), function (\Symfony\Contracts\Cache\ItemInterface $item) use ($context, $macros, $blocks) {
                        return \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                            // line 27
                            yield ",{
          \"@context\":\"http://schema.org\",
          \"@type\":\"ItemList\",
          \"itemListElement\":[";
                            // line 31
                            $context['_parent'] = $context;
                            $context['_seq'] = CoreExtension::ensureTraversable($this->extensions['Cecil\Renderer\Extension\Core']->sortByWeight(Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 31, $this->source); })()), "menus", [], "any", false, false, false, 31), "main", [], "any", false, false, false, 31), function ($__i__) use ($context, $macros) { $context["i"] = $__i__; return (CoreExtension::getAttribute($this->env, $this->source, (isset($context["i"]) || array_key_exists("i", $context) ? $context["i"] : (function () { throw new RuntimeError('Variable "i" does not exist.', 31, $this->source); })()), "id", [], "any", false, false, false, 31) != CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 31, $this->source); })()), "home", [], "any", false, false, false, 31)); })));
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
                            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                                yield "
            {
              \"@type\": \"SiteNavigationElement\",
              \"position\": ";
                                // line 34
                                yield CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 34);
                                yield ",
              \"name\": \"";
                                // line 35
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "page", [CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 35)], "method", false, true, false, 35), "title", [], "any", true, true, false, 35)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 35, $this->source); })()), "page", [CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 35)], "method", false, false, false, 35), "title", [], "any", false, false, false, 35), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, false, 35))) : (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, false, 35))));
                                yield "\",
              \"description\": \"";
                                // line 36
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "page", [CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 36)], "method", false, true, false, 36), "description", [], "any", true, true, false, 36)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 36, $this->source); })()), "page", [CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 36)], "method", false, false, false, 36), "description", [], "any", false, false, false, 36))) : ("")));
                                yield "\",
              \"url\": \"";
                                // line 37
                                yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, false, 37), ["canonical" => true]);
                                yield "\"
            }";
                                // line 38
                                if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                    yield ",";
                                }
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
                            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
                            $context = array_intersect_key($context, $_parent) + $_parent;
                            // line 39
                            yield "
          ]
        }";
                            yield from [];
                        })());;
                    })
;
                }
                // line 44
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 44, $this->source); })()), "section", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 46
                    yield ",{
          \"@context\": \"https://schema.org\",
          \"@type\": \"BreadcrumbList\",
          \"itemListElement\": [{
            \"@type\": \"ListItem\",
            \"position\": 1,
            \"name\": \"";
                    // line 52
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["site"] ?? null), "page", [CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 52, $this->source); })()), "section", [], "any", false, false, false, 52)], "method", false, true, false, 52), "title", [], "any", true, true, false, 52)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 52, $this->source); })()), "page", [CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 52, $this->source); })()), "section", [], "any", false, false, false, 52)], "method", false, false, false, 52), "title", [], "any", false, false, false, 52), CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 52, $this->source); })()), "section", [], "any", false, false, false, 52))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 52, $this->source); })()), "section", [], "any", false, false, false, 52))));
                    yield "\",
            \"item\": \"";
                    // line 53
                    yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 53, $this->source); })()), "section", [], "any", false, false, false, 53), ["canonical" => true]);
                    yield "\"";
                    // line 54
                    if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 54, $this->source); })()), "type", [], "any", false, false, false, 54) != "section")) {
                        yield "
          },{
            \"@type\": \"ListItem\",
            \"position\": 2,
            \"name\": \"";
                        // line 58
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 58, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 58, $this->source); })()), "title", [], "any", false, false, false, 58))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 58, $this->source); })()), "title", [], "any", false, false, false, 58))));
                        yield "\",
            \"item\": \"";
                        // line 59
                        yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 59, $this->source); })()), ["canonical" => true]);
                        yield "\"";
                    }
                    // line 60
                    yield "
          }]
        }";
                    // line 64
                    if (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 64, $this->source); })()), "section", [], "any", false, false, false, 64) == ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["config"] ?? null), "metatags", [], "any", false, true, false, 64), "articles", [], "any", true, true, false, 64)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["config"]) || array_key_exists("config", $context) ? $context["config"] : (function () { throw new RuntimeError('Variable "config" does not exist.', 64, $this->source); })()), "metatags", [], "any", false, false, false, 64), "articles", [], "any", false, false, false, 64), "blog")) : ("blog"))) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 64, $this->source); })()), "type", [], "any", false, false, false, 64) != "section"))) {
                        // line 65
                        yield ",{
          \"@context\": \"https://schema.org\",
          \"@type\": \"NewsArticle\",
          \"mainEntityOfPage\": {
            \"@type\": \"WebPage\",
            \"@id\": \"";
                        // line 70
                        yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 70, $this->source); })()), ["canonical" => true]);
                        yield "\"
          },
          \"headline\": \"";
                        // line 72
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 72, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 72, $this->source); })()), "title", [], "any", false, false, false, 72))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 72, $this->source); })()), "title", [], "any", false, false, false, 72))));
                        yield "\",";
                        // line 73
                        if (array_key_exists("image", $context)) {
                            yield "
          \"image\": [
            \"";
                            // line 75
                            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 75, $this->source); })()), ["canonical" => true]);
                            yield "\"
          ],";
                        } elseif (CoreExtension::getAttribute($this->env, $this->source,                         // line 77
($context["page"] ?? null), "image", [], "any", true, true, false, 77)) {
                            yield "
          \"image\": [
            \"";
                            // line 79
                            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 79, $this->source); })()), "image", [], "any", false, false, false, 79), ["canonical" => true]);
                            yield "\"
          ],";
                        }
                        // line 81
                        yield "
          \"datePublished\": \"";
                        // line 82
                        yield $this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 82, $this->source); })()), "date", [], "any", false, false, false, 82), "Y-m-dTH:i:sP");
                        yield "\",
          \"dateModified\": \"";
                        // line 83
                        yield $this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 83, $this->source); })()), "date", [], "any", false, false, false, 83), "Y-m-dTH:i:sP");
                        yield "\",";
                        // line 84
                        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "name", [], "any", true, true, false, 84)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 84, $this->source); })()), "name", [], "any", false, false, false, 84), "")) : ("")))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield "
          \"author\": {
            \"@type\": \"Person\",
            \"name\": \"";
                            // line 87
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 87, $this->source); })()), "name", [], "any", false, false, false, 87));
                            yield "\"";
                            // line 88
                            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "url", [], "any", true, true, false, 88)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 88, $this->source); })()), "url", [], "any", false, false, false, 88), "")) : ("")))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                yield ",
            \"url\": \"";
                                // line 89
                                yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 89, $this->source); })()), "url", [], "any", false, false, false, 89);
                                yield "\"";
                            }
                            // line 91
                            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "image", [], "any", true, true, false, 91)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 91, $this->source); })()), "image", [], "any", false, false, false, 91), "")) : ("")))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                yield ",
            \"image\": \"";
                                // line 92
                                yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 92, $this->source); })()), "image", [], "any", false, false, false, 92);
                                yield "\"";
                            }
                            // line 94
                            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "title", [], "any", true, true, false, 94)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 94, $this->source); })()), "title", [], "any", false, false, false, 94), "")) : ("")))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                yield ",
            \"jobTitle\": \"";
                                // line 95
                                yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 95, $this->source); })()), "title", [], "any", false, false, false, 95);
                                yield "\"";
                            }
                            // line 97
                            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "email", [], "any", true, true, false, 97)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 97, $this->source); })()), "email", [], "any", false, false, false, 97), "")) : ("")))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                yield ",
            \"email\": \"";
                                // line 98
                                yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 98, $this->source); })()), "email", [], "any", false, false, false, 98);
                                yield "\"";
                            }
                            // line 100
                            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(((CoreExtension::getAttribute($this->env, $this->source, ($context["author"] ?? null), "telephone", [], "any", true, true, false, 100)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 100, $this->source); })()), "telephone", [], "any", false, false, false, 100), "")) : ("")))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                yield ",
            \"telephone\": \"";
                                // line 101
                                yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["author"]) || array_key_exists("author", $context) ? $context["author"] : (function () { throw new RuntimeError('Variable "author" does not exist.', 101, $this->source); })()), "telephone", [], "any", false, false, false, 101);
                                yield "\"";
                            }
                            // line 102
                            yield "
          },";
                        }
                        // line 104
                        yield "
          \"publisher\": {
            \"@type\": \"Organization\",
            \"name\": \"";
                        // line 107
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["site"]) || array_key_exists("site", $context) ? $context["site"] : (function () { throw new RuntimeError('Variable "site" does not exist.', 107, $this->source); })()), "title", [], "any", false, false, false, 107));
                        yield "\"";
                        // line 108
                        if (((isset($context["favicon_asset"]) || array_key_exists("favicon_asset", $context) ? $context["favicon_asset"] : (function () { throw new RuntimeError('Variable "favicon_asset" does not exist.', 108, $this->source); })()) &&  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["favicon_asset"]) || array_key_exists("favicon_asset", $context) ? $context["favicon_asset"] : (function () { throw new RuntimeError('Variable "favicon_asset" does not exist.', 108, $this->source); })()), "missing", [], "any", false, false, false, 108))) {
                            yield ",
            \"logo\": {
              \"@type\": \"ImageObject\",
              \"url\": \"";
                            // line 111
                            yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["favicon_asset"]) || array_key_exists("favicon_asset", $context) ? $context["favicon_asset"] : (function () { throw new RuntimeError('Variable "favicon_asset" does not exist.', 111, $this->source); })()), ["canonical" => true]);
                            yield "\"
            }";
                        }
                        // line 113
                        yield "
          }
        }";
                    }
                }
                // line 120
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["opengraph"] ?? null), "video", [], "any", true, true, false, 120)) {
                    // line 121
                    yield ",{
          \"@context\": \"https://schema.org\",
          \"@type\": \"VideoObject\",
          \"name\": \"";
                    // line 124
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 124, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 124, $this->source); })()), "title", [], "any", false, false, false, 124))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 124, $this->source); })()), "title", [], "any", false, false, false, 124))));
                    yield "\",";
                    // line 125
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "description", [], "any", true, true, false, 125)) {
                        yield "
          \"description\": \"";
                        // line 126
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 126, $this->source); })()), "description", [], "any", false, false, false, 126));
                        yield "\",";
                    }
                    // line 127
                    yield "
          \"thumbnailUrl\": [
            \"";
                    // line 129
                    yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, $this->extensions['Cecil\Renderer\Extension\Core']->asset(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 129, $this->source); })()), "poster", [], "any", false, false, false, 129)), ["canonical" => true]);
                    yield "\"
          ],
          \"uploadDate\": \"";
                    // line 131
                    yield $this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 131, $this->source); })()), "date", [], "any", false, false, false, 131), "Y-m-dTH:i:sP");
                    yield "\",";
                    // line 132
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "duration", [], "any", true, true, false, 132)) {
                        yield "
          \"duration\": \"";
                        // line 133
                        yield \Cecil\Util\Date::durationToIso8601(CoreExtension::getAttribute($this->env, $this->source, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 133, $this->source); })()), "duration", [], "any", false, false, false, 133));
                        yield "\",";
                    }
                    // line 134
                    yield "
          \"contentUrl\": \"";
                    // line 135
                    yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, CoreExtension::getAttribute($this->env, $this->source, (isset($context["opengraph"]) || array_key_exists("opengraph", $context) ? $context["opengraph"] : (function () { throw new RuntimeError('Variable "opengraph" does not exist.', 135, $this->source); })()), "video", [], "any", false, false, false, 135), ["canonical" => true]);
                    yield "\",
          \"embedUrl\": \"";
                    // line 136
                    yield $this->extensions['Cecil\Renderer\Extension\Core']->url($context, (isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 136, $this->source); })()), ["canonical" => true, "format" => "iframe"]);
                    yield "\"
        }";
                }
                // line 138
                yield "
      ]
    ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 2
            yield $this->extensions['Cecil\Renderer\Extension\Core']->minifyJs($_v0);
            // line 140
            yield "</script>";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/jsonld.js.twig";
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
        return array (  420 => 140,  418 => 2,  412 => 138,  407 => 136,  403 => 135,  400 => 134,  396 => 133,  392 => 132,  389 => 131,  384 => 129,  380 => 127,  376 => 126,  372 => 125,  369 => 124,  364 => 121,  362 => 120,  356 => 113,  351 => 111,  345 => 108,  342 => 107,  337 => 104,  333 => 102,  329 => 101,  325 => 100,  321 => 98,  317 => 97,  313 => 95,  309 => 94,  305 => 92,  301 => 91,  297 => 89,  293 => 88,  290 => 87,  284 => 84,  281 => 83,  277 => 82,  274 => 81,  269 => 79,  264 => 77,  260 => 75,  255 => 73,  252 => 72,  247 => 70,  240 => 65,  238 => 64,  234 => 60,  230 => 59,  226 => 58,  219 => 54,  216 => 53,  212 => 52,  204 => 46,  202 => 44,  193 => 39,  177 => 38,  173 => 37,  169 => 36,  165 => 35,  161 => 34,  140 => 31,  135 => 27,  132 => 26,  130 => 25,  123 => 21,  119 => 19,  101 => 18,  82 => 17,  78 => 15,  74 => 13,  70 => 12,  67 => 11,  63 => 10,  59 => 9,  53 => 5,  50 => 4,  46 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "partials/jsonld.js.twig", "C:\\Users\\jourd\\Desktop\\Git-Hub-Projects\\scotia-static-cecil\\vendor\\cecil\\cecil\\resources\\layouts\\partials\\jsonld.js.twig");
    }
}
