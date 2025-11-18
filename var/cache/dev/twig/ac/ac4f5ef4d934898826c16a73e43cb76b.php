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

/* home/index.html.twig */
class __TwigTemplate_3f5d928e9440bbc957d2d5a6acb4931f extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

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

        yield "MedCare – Votre Cabinet Médical";
        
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
        yield "<style>
    .hero-section {
        background: linear-gradient(to right, #f8fbff, #eef7ff);
        padding: 80px 0;
    }
    .hero-title {
        font-size: 3rem;
        font-weight: 700;
        color: #083a70;
    }
    .hero-subtitle {
        font-size: 1.2rem;
        color: #3a5674;
    }
    .search-box {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .category-icon {
        font-size: 2rem;
        color: #0d6efd;
    }
    .category-card:hover {
        background: #eef5ff;
        cursor: pointer;
        transition: 0.3s;
    }
</style>

<!-- ============================
         HERO SECTION
============================= -->
<section class=\"hero-section\">
    <div class=\"container\">
        <div class=\"row align-items-center\">

            <div class=\"col-lg-6\">
                <h1 class=\"hero-title\">
                    Prenez rapidement un rendez-vous <br> avec votre médecin !
                </h1>
                <p class=\"hero-subtitle mt-3\">
                    Choisissez votre médecin, sélectionnez la date souhaitée et recevez une confirmation instantanée par email.
                </p>

                <div class=\"mt-4\">
                    <a href=\"";
        // line 53
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("appointment_request");
        yield "\" class=\"btn btn-primary btn-lg me-2\">
                        Prendre un rendez-vous
                    </a>
                    <a href=\"";
        // line 56
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\" class=\"btn btn-outline-primary btn-lg\">
                        Se connecter
                    </a>
                </div>
            </div>

            <div class=\"col-lg-6 text-center\">
                <img src=\"https://cdn-icons-png.flaticon.com/512/3874/3874759.png\" width=\"350px\" class=\"img-fluid\" alt=\"Doctors\">
            </div>
        </div>
    </div>
</section>

<!-- ============================
         SEARCH BAR
============================= -->
<section class=\"container mt-5\">
    <div class=\"search-box\">
        <div class=\"row g-3\">

            <div class=\"col-md-3\">
                <input type=\"text\" class=\"form-control\" placeholder=\"Nom du médecin\">
            </div>

            <div class=\"col-md-3\">
                <select class=\"form-select\">
                    <option selected>Spécialité</option>
                    <option>Cardiologie</option>
                    <option>ORL</option>
                    <option>Dermatologie</option>
                    <option>Psychiatrie</option>
                </select>
            </div>

            <div class=\"col-md-3\">
                <select class=\"form-select\">
                    <option selected>Pays</option>
                    <option>Tunisie</option>
                </select>
            </div>

            <div class=\"col-md-2\">
                <input type=\"text\" class=\"form-control\" placeholder=\"Ville\">
            </div>

            <div class=\"col-md-1 text-end\">
                <button class=\"btn btn-primary w-100\">
                    <i class=\"bi bi-search\"></i>
                </button>
            </div>

        </div>
    </div>
</section>

<!-- ============================
         CATEGORIES
============================= -->
<section class=\"container mt-5\">
    <h2 class=\"fw-bold mb-3\">Services Médicaux</h2>

    <div class=\"row g-3\">

        <div class=\"col-md-3\">
            <div class=\"p-3 border rounded category-card text-center\">
                <div class=\"category-icon mb-2\">
                    <i class=\"bi bi-person-badge\"></i>
                </div>
                <h5>Médecins</h5>
            </div>
        </div>

        <div class=\"col-md-3\">
            <div class=\"p-3 border rounded category-card text-center\">
                <div class=\"category-icon mb-2\">
                    <i class=\"bi bi-capsule\"></i>
                </div>
                <h5>Médicaments</h5>
            </div>
        </div>

        <div class=\"col-md-3\">
            <div class=\"p-3 border rounded category-card text-center\">
                <div class=\"category-icon mb-2\">
                    <i class=\"bi bi-question-circle\"></i>
                </div>
                <h5>Questions médicales</h5>
            </div>
        </div>

        <div class=\"col-md-3\">
            <div class=\"p-3 border rounded category-card text-center\">
                <div class=\"category-icon mb-2\">
                    <i class=\"bi bi-journal-medical\"></i>
                </div>
                <h5>Magazine Santé</h5>
            </div>
        </div>

    </div>
</section>

<!-- ============================
         WHY CHOOSE US
============================= -->
<section class=\"container mt-5 mb-5\">
    <h2 class=\"fw-bold mb-4\">Pourquoi prendre rendez-vous avec MedCare ?</h2>

    <div class=\"row g-4\">

        <div class=\"col-md-4\">
            <div class=\"p-4 border rounded text-center\">
                <img src=\"https://cdn-icons-png.flaticon.com/512/1828/1828640.png\" width=\"60\">
                <h5 class=\"mt-3\">Rapide</h5>
                <p>Réservez en quelques clics sans appels ni longues attentes.</p>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"p-4 border rounded text-center\">
                <img src=\"https://cdn-icons-png.flaticon.com/512/1828/1828675.png\" width=\"60\">
                <h5 class=\"mt-3\">Fiable</h5>
                <p>Données protégées, système sécurisé et médecins certifiés.</p>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"p-4 border rounded text-center\">
                <img src=\"https://cdn-icons-png.flaticon.com/512/3523/3523063.png\" width=\"60\">
                <h5 class=\"mt-3\">Confirmations instantanées</h5>
                <p>Recevez un email de confirmation dès que l’administration valide votre rendez-vous.</p>
            </div>
        </div>

    </div>
</section>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "home/index.html.twig";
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
        return array (  140 => 56,  134 => 53,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}MedCare – Votre Cabinet Médical{% endblock %}

{% block body %}
<style>
    .hero-section {
        background: linear-gradient(to right, #f8fbff, #eef7ff);
        padding: 80px 0;
    }
    .hero-title {
        font-size: 3rem;
        font-weight: 700;
        color: #083a70;
    }
    .hero-subtitle {
        font-size: 1.2rem;
        color: #3a5674;
    }
    .search-box {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .category-icon {
        font-size: 2rem;
        color: #0d6efd;
    }
    .category-card:hover {
        background: #eef5ff;
        cursor: pointer;
        transition: 0.3s;
    }
</style>

<!-- ============================
         HERO SECTION
============================= -->
<section class=\"hero-section\">
    <div class=\"container\">
        <div class=\"row align-items-center\">

            <div class=\"col-lg-6\">
                <h1 class=\"hero-title\">
                    Prenez rapidement un rendez-vous <br> avec votre médecin !
                </h1>
                <p class=\"hero-subtitle mt-3\">
                    Choisissez votre médecin, sélectionnez la date souhaitée et recevez une confirmation instantanée par email.
                </p>

                <div class=\"mt-4\">
                    <a href=\"{{ path('appointment_request') }}\" class=\"btn btn-primary btn-lg me-2\">
                        Prendre un rendez-vous
                    </a>
                    <a href=\"{{ path('app_login') }}\" class=\"btn btn-outline-primary btn-lg\">
                        Se connecter
                    </a>
                </div>
            </div>

            <div class=\"col-lg-6 text-center\">
                <img src=\"https://cdn-icons-png.flaticon.com/512/3874/3874759.png\" width=\"350px\" class=\"img-fluid\" alt=\"Doctors\">
            </div>
        </div>
    </div>
</section>

<!-- ============================
         SEARCH BAR
============================= -->
<section class=\"container mt-5\">
    <div class=\"search-box\">
        <div class=\"row g-3\">

            <div class=\"col-md-3\">
                <input type=\"text\" class=\"form-control\" placeholder=\"Nom du médecin\">
            </div>

            <div class=\"col-md-3\">
                <select class=\"form-select\">
                    <option selected>Spécialité</option>
                    <option>Cardiologie</option>
                    <option>ORL</option>
                    <option>Dermatologie</option>
                    <option>Psychiatrie</option>
                </select>
            </div>

            <div class=\"col-md-3\">
                <select class=\"form-select\">
                    <option selected>Pays</option>
                    <option>Tunisie</option>
                </select>
            </div>

            <div class=\"col-md-2\">
                <input type=\"text\" class=\"form-control\" placeholder=\"Ville\">
            </div>

            <div class=\"col-md-1 text-end\">
                <button class=\"btn btn-primary w-100\">
                    <i class=\"bi bi-search\"></i>
                </button>
            </div>

        </div>
    </div>
</section>

<!-- ============================
         CATEGORIES
============================= -->
<section class=\"container mt-5\">
    <h2 class=\"fw-bold mb-3\">Services Médicaux</h2>

    <div class=\"row g-3\">

        <div class=\"col-md-3\">
            <div class=\"p-3 border rounded category-card text-center\">
                <div class=\"category-icon mb-2\">
                    <i class=\"bi bi-person-badge\"></i>
                </div>
                <h5>Médecins</h5>
            </div>
        </div>

        <div class=\"col-md-3\">
            <div class=\"p-3 border rounded category-card text-center\">
                <div class=\"category-icon mb-2\">
                    <i class=\"bi bi-capsule\"></i>
                </div>
                <h5>Médicaments</h5>
            </div>
        </div>

        <div class=\"col-md-3\">
            <div class=\"p-3 border rounded category-card text-center\">
                <div class=\"category-icon mb-2\">
                    <i class=\"bi bi-question-circle\"></i>
                </div>
                <h5>Questions médicales</h5>
            </div>
        </div>

        <div class=\"col-md-3\">
            <div class=\"p-3 border rounded category-card text-center\">
                <div class=\"category-icon mb-2\">
                    <i class=\"bi bi-journal-medical\"></i>
                </div>
                <h5>Magazine Santé</h5>
            </div>
        </div>

    </div>
</section>

<!-- ============================
         WHY CHOOSE US
============================= -->
<section class=\"container mt-5 mb-5\">
    <h2 class=\"fw-bold mb-4\">Pourquoi prendre rendez-vous avec MedCare ?</h2>

    <div class=\"row g-4\">

        <div class=\"col-md-4\">
            <div class=\"p-4 border rounded text-center\">
                <img src=\"https://cdn-icons-png.flaticon.com/512/1828/1828640.png\" width=\"60\">
                <h5 class=\"mt-3\">Rapide</h5>
                <p>Réservez en quelques clics sans appels ni longues attentes.</p>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"p-4 border rounded text-center\">
                <img src=\"https://cdn-icons-png.flaticon.com/512/1828/1828675.png\" width=\"60\">
                <h5 class=\"mt-3\">Fiable</h5>
                <p>Données protégées, système sécurisé et médecins certifiés.</p>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"p-4 border rounded text-center\">
                <img src=\"https://cdn-icons-png.flaticon.com/512/3523/3523063.png\" width=\"60\">
                <h5 class=\"mt-3\">Confirmations instantanées</h5>
                <p>Recevez un email de confirmation dès que l’administration valide votre rendez-vous.</p>
            </div>
        </div>

    </div>
</section>

{% endblock %}
", "home/index.html.twig", "D:\\Fac\\Ing\\1ere\\S1\\Web\\medical\\templates\\home\\index.html.twig");
    }
}
