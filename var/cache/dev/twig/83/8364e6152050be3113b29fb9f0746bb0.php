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

/* base.html.twig */
class __TwigTemplate_bb65424a1c1d09987cc323bf1e81681d extends Template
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
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>";
        // line 5
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>

    <!-- Favicon -->
    <link rel=\"icon\" href=\"https://cdn-icons-png.flaticon.com/512/2966/2966327.png\">

    <!-- Bootstrap -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\" rel=\"stylesheet\">

    <!-- FontAwesome Icons -->
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css\">

    <!-- Google Fonts -->
    <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap\" rel=\"stylesheet\">

    <!-- Custom Global Styles -->
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            color: #1a2b4c;
        }

        .navbar {
            background: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            font-weight: 700;
            color: #0069d9 !important;
        }

        .nav-link {
            font-weight: 600;
            color: #1e3a8a !important;
        }

        footer {
            background: #f1f5f9;
            padding: 25px 0;
            margin-top: 50px;
            text-align: center;
            color: #475569;
            font-size: 14px;
        }
    </style>

    ";
        // line 52
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 54
        yield "</head>

<body>

<!-- NAVBAR -->
<nav class=\"navbar navbar-expand-lg navbar-light sticky-top\">
    <div class=\"container\">
        <a class=\"navbar-brand\" href=\"/\">
            <i class=\"fas fa-heartbeat me-2\"></i> MedCare
        </a>

        <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\">
            <span class=\"navbar-toggler-icon\"></span>
        </button>

        <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
            <ul class=\"navbar-nav ms-auto\">

                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"/\">Accueil</a>
                </li>

                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"";
        // line 77
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("appointment_request");
        yield "\">Prendre rendez-vous</a>
                </li>

                <!-- If user logged in -->
                ";
        // line 81
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 81, $this->source); })()), "user", [], "any", false, false, false, 81)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 82
            yield "                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"";
            // line 83
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("doctor_dashboard");
            yield "\">Tableau de bord</a>
                    </li>

                    <li class=\"nav-item\">
                        <a class=\"nav-link text-danger\" href=\"";
            // line 87
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\">Déconnexion</a>
                    </li>

                ";
        } else {
            // line 91
            yield "                    <li class=\"nav-item\">
                        <a class=\"btn btn-primary ms-3\" href=\"";
            // line 92
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\">
                            <i class=\"fas fa-user\"></i> Se connecter
                        </a>
                    </li>
                ";
        }
        // line 97
        yield "            </ul>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main>
    ";
        // line 104
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 105
        yield "</main>

<!-- FOOTER -->
<footer>
    <p>&copy; ";
        // line 109
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " MedCare — Tous droits réservés.</p>
</footer>

<!-- JS -->
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js\"></script>

";
        // line 115
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 117
        yield "
</body>
</html>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "MedCare";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 52
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 53
        yield "    ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 104
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 115
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  259 => 115,  243 => 104,  235 => 53,  225 => 52,  208 => 5,  197 => 117,  195 => 115,  186 => 109,  180 => 105,  178 => 104,  169 => 97,  161 => 92,  158 => 91,  151 => 87,  144 => 83,  141 => 82,  139 => 81,  132 => 77,  107 => 54,  105 => 52,  55 => 5,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>{% block title %}MedCare{% endblock %}</title>

    <!-- Favicon -->
    <link rel=\"icon\" href=\"https://cdn-icons-png.flaticon.com/512/2966/2966327.png\">

    <!-- Bootstrap -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\" rel=\"stylesheet\">

    <!-- FontAwesome Icons -->
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css\">

    <!-- Google Fonts -->
    <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap\" rel=\"stylesheet\">

    <!-- Custom Global Styles -->
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            color: #1a2b4c;
        }

        .navbar {
            background: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            font-weight: 700;
            color: #0069d9 !important;
        }

        .nav-link {
            font-weight: 600;
            color: #1e3a8a !important;
        }

        footer {
            background: #f1f5f9;
            padding: 25px 0;
            margin-top: 50px;
            text-align: center;
            color: #475569;
            font-size: 14px;
        }
    </style>

    {% block stylesheets %}
    {% endblock %}
</head>

<body>

<!-- NAVBAR -->
<nav class=\"navbar navbar-expand-lg navbar-light sticky-top\">
    <div class=\"container\">
        <a class=\"navbar-brand\" href=\"/\">
            <i class=\"fas fa-heartbeat me-2\"></i> MedCare
        </a>

        <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\">
            <span class=\"navbar-toggler-icon\"></span>
        </button>

        <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
            <ul class=\"navbar-nav ms-auto\">

                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"/\">Accueil</a>
                </li>

                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"{{ path('appointment_request') }}\">Prendre rendez-vous</a>
                </li>

                <!-- If user logged in -->
                {% if app.user %}
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"{{ path('doctor_dashboard') }}\">Tableau de bord</a>
                    </li>

                    <li class=\"nav-item\">
                        <a class=\"nav-link text-danger\" href=\"{{ path('app_logout') }}\">Déconnexion</a>
                    </li>

                {% else %}
                    <li class=\"nav-item\">
                        <a class=\"btn btn-primary ms-3\" href=\"{{ path('app_login') }}\">
                            <i class=\"fas fa-user\"></i> Se connecter
                        </a>
                    </li>
                {% endif %}
            </ul>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main>
    {% block body %}{% endblock %}
</main>

<!-- FOOTER -->
<footer>
    <p>&copy; {{ \"now\"|date(\"Y\") }} MedCare — Tous droits réservés.</p>
</footer>

<!-- JS -->
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js\"></script>

{% block javascripts %}
{% endblock %}

</body>
</html>
", "base.html.twig", "D:\\Fac\\Ing\\1ere\\S1\\Web\\medical\\templates\\base.html.twig");
    }
}
