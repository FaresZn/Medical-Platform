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

/* admin_appointment/index.html.twig */
class __TwigTemplate_d94f70a8059d2b35f5e9c50490cee158 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin_appointment/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 4
        yield "<div class=\"container mt-5\">
    <h2>Pending Appointment Requests</h2>
    <hr>

    ";
        // line 8
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["appointments"]) || array_key_exists("appointments", $context) ? $context["appointments"] : (function () { throw new RuntimeError('Variable "appointments" does not exist.', 8, $this->source); })()))) {
            // line 9
            yield "        <div class=\"alert alert-info\">No pending appointment requests.</div>
    ";
        } else {
            // line 11
            yield "
        <table class=\"table table-bordered table-striped mt-4\">
            <thead class=\"table-dark\">
                <tr>
                    <th>Patient</th>
                    <th>Email</th>
                    <th>Symptoms</th>
                    <th>Preferred Date</th>
                    <th>Submitted At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            ";
            // line 25
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["appointments"]) || array_key_exists("appointments", $context) ? $context["appointments"] : (function () { throw new RuntimeError('Variable "appointments" does not exist.', 25, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["request"]) {
                // line 26
                yield "                <tr>
                    <td>";
                // line 27
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["request"], "firstname", [], "any", false, false, false, 27), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["request"], "lastname", [], "any", false, false, false, 27), "html", null, true);
                yield "</td>
                    <td>";
                // line 28
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["request"], "email", [], "any", false, false, false, 28), "html", null, true);
                yield "</td>
                    <td>";
                // line 29
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["request"], "symptoms", [], "any", false, false, false, 29), "html", null, true);
                yield "</td>
                    <td>";
                // line 30
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["request"], "appointmentTime", [], "any", false, false, false, 30), "Y-m-d H:i"), "html", null, true);
                yield "</td>
                    <td>";
                // line 31
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["request"], "createdAt", [], "any", false, false, false, 31), "Y-m-d H:i"), "html", null, true);
                yield "</td>
                    <td>
                        <a href=\"";
                // line 33
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_assign_doctor", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["request"], "id", [], "any", false, false, false, 33)]), "html", null, true);
                yield "\"
                           class=\"btn btn-primary btn-sm\">
                           Assign to Doctor
                        </a>
                    </td>
                </tr>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['request'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 40
            yield "            </tbody>
        </table>

    ";
        }
        // line 44
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin_appointment/index.html.twig";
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
        return array (  144 => 44,  138 => 40,  125 => 33,  120 => 31,  116 => 30,  112 => 29,  108 => 28,  102 => 27,  99 => 26,  95 => 25,  79 => 11,  75 => 9,  73 => 8,  67 => 4,  57 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block body %}
<div class=\"container mt-5\">
    <h2>Pending Appointment Requests</h2>
    <hr>

    {% if appointments is empty %}
        <div class=\"alert alert-info\">No pending appointment requests.</div>
    {% else %}

        <table class=\"table table-bordered table-striped mt-4\">
            <thead class=\"table-dark\">
                <tr>
                    <th>Patient</th>
                    <th>Email</th>
                    <th>Symptoms</th>
                    <th>Preferred Date</th>
                    <th>Submitted At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            {% for request in appointments %}
                <tr>
                    <td>{{ request.firstname }} {{ request.lastname }}</td>
                    <td>{{ request.email }}</td>
                    <td>{{ request.symptoms }}</td>
                    <td>{{ request.appointmentTime|date('Y-m-d H:i') }}</td>
                    <td>{{ request.createdAt|date('Y-m-d H:i') }}</td>
                    <td>
                        <a href=\"{{ path('admin_assign_doctor', { id: request.id }) }}\"
                           class=\"btn btn-primary btn-sm\">
                           Assign to Doctor
                        </a>
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>

    {% endif %}
</div>
{% endblock %}
", "admin_appointment/index.html.twig", "D:\\Fac\\Ing\\1ere\\S1\\Web\\medical\\templates\\admin_appointment\\index.html.twig");
    }
}
