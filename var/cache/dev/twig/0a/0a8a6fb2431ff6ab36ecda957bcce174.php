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

/* admin/dashboard.html.twig */
class __TwigTemplate_fd7dc6d89109076a9b436d5bf7609674 extends Template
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
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Admin Dashboard";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "<div class=\"container py-5\">

    <!-- HEADER -->
    <div class=\"text-center mb-5\">
        <h1 class=\"fw-bold\" style=\"color:#0a3d62;\">Tableau de bord Administrateur</h1>
        <p class=\"text-muted mt-2\">
            Bonjour <strong>";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 12, $this->source); })()), "user", [], "any", false, false, false, 12), "firstname", [], "any", false, false, false, 12), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 12, $this->source); })()), "user", [], "any", false, false, false, 12), "lastname", [], "any", false, false, false, 12), "html", null, true);
        yield "</strong>,  
            gérez les services de votre cabinet médical en toute simplicité.
        </p>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class=\"row g-4\">

        <!-- Appointments -->
        <div class=\"col-md-6\">
            <a href=\"";
        // line 22
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_appointments");
        yield "\" class=\"text-decoration-none\">
                <div class=\"card shadow-lg border-0 rounded-4 h-100 hover-card\">
                    <div class=\"card-body p-4 d-flex align-items-center\">
                        <div class=\"icon-box me-3\">
                            <i class=\"fas fa-calendar-check fa-2x text-primary\"></i>
                        </div>
                        <div>
                            <h4 class=\"fw-bold\">Gérer les rendez-vous</h4>
                            <p class=\"text-muted mb-0\">
                                Approuver, attribuer ou confirmer les demandes de rendez-vous.
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Doctors -->
        <div class=\"col-md-6\">
            <a href=\"";
        // line 41
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_doctors");
        yield "\" class=\"text-decoration-none\">
                <div class=\"card shadow-lg border-0 rounded-4 h-100 hover-card\">
                    <div class=\"card-body p-4 d-flex align-items-center\">
                        <div class=\"icon-box me-3\">
                            <i class=\"fas fa-user-md fa-2x text-success\"></i>
                        </div>
                        <div>
                            <h4 class=\"fw-bold\">Gérer les médecins</h4>
                            <p class=\"text-muted mb-0\">
                                Ajouter, mettre à jour ou supprimer des médecins.
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<!-- EXTRA STYLES -->
<style>
    .hover-card {
        transition: transform .2s, box-shadow .2s;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .icon-box {
        background: #f1f2f6;
        padding: 15px;
        border-radius: 15px;
    }
</style>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/dashboard.html.twig";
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
        return array (  130 => 41,  108 => 22,  93 => 12,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Admin Dashboard{% endblock %}

{% block body %}
<div class=\"container py-5\">

    <!-- HEADER -->
    <div class=\"text-center mb-5\">
        <h1 class=\"fw-bold\" style=\"color:#0a3d62;\">Tableau de bord Administrateur</h1>
        <p class=\"text-muted mt-2\">
            Bonjour <strong>{{ app.user.firstname }} {{ app.user.lastname }}</strong>,  
            gérez les services de votre cabinet médical en toute simplicité.
        </p>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class=\"row g-4\">

        <!-- Appointments -->
        <div class=\"col-md-6\">
            <a href=\"{{ path('admin_appointments') }}\" class=\"text-decoration-none\">
                <div class=\"card shadow-lg border-0 rounded-4 h-100 hover-card\">
                    <div class=\"card-body p-4 d-flex align-items-center\">
                        <div class=\"icon-box me-3\">
                            <i class=\"fas fa-calendar-check fa-2x text-primary\"></i>
                        </div>
                        <div>
                            <h4 class=\"fw-bold\">Gérer les rendez-vous</h4>
                            <p class=\"text-muted mb-0\">
                                Approuver, attribuer ou confirmer les demandes de rendez-vous.
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Doctors -->
        <div class=\"col-md-6\">
            <a href=\"{{ path('admin_doctors') }}\" class=\"text-decoration-none\">
                <div class=\"card shadow-lg border-0 rounded-4 h-100 hover-card\">
                    <div class=\"card-body p-4 d-flex align-items-center\">
                        <div class=\"icon-box me-3\">
                            <i class=\"fas fa-user-md fa-2x text-success\"></i>
                        </div>
                        <div>
                            <h4 class=\"fw-bold\">Gérer les médecins</h4>
                            <p class=\"text-muted mb-0\">
                                Ajouter, mettre à jour ou supprimer des médecins.
                            </p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<!-- EXTRA STYLES -->
<style>
    .hover-card {
        transition: transform .2s, box-shadow .2s;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .icon-box {
        background: #f1f2f6;
        padding: 15px;
        border-radius: 15px;
    }
</style>

{% endblock %}
", "admin/dashboard.html.twig", "D:\\Fac\\Ing\\1ere\\S1\\Web\\medical\\templates\\admin\\dashboard.html.twig");
    }
}
