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

/* admin/appointments/index.html.twig */
class __TwigTemplate_7124f9d025eb9b4d3b167197b313a617 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/appointments/index.html.twig"));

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
        yield "<div class=\"container mt-4\">
    <h2 class=\"mb-4\">Appointment Requests</h2>

    ";
        // line 7
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 7, $this->source); })()), "flashes", ["success"], "method", false, false, false, 7));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 8
            yield "        <div class=\"alert alert-success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 10
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 10, $this->source); })()), "flashes", ["error"], "method", false, false, false, 10));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 11
            yield "        <div class=\"alert alert-danger\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 13
        yield "
    <table class=\"table table-bordered table-striped\">
        <thead>
            <tr>
                <th>#ID</th>
                <th>Patient</th>
                <th>Email</th>
                <th>Symptoms</th>
                <th>Preferred Date</th>
                <th>Status</th>
                <th>Assigned Doctor</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        ";
        // line 29
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["appointments"]) || array_key_exists("appointments", $context) ? $context["appointments"] : (function () { throw new RuntimeError('Variable "appointments" does not exist.', 29, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["appo"]) {
            // line 30
            yield "            <tr>
                <td>";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "id", [], "any", false, false, false, 31), "html", null, true);
            yield "</td>
                <td>";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "firstname", [], "any", false, false, false, 32), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "lastname", [], "any", false, false, false, 32), "html", null, true);
            yield "</td>
                <td>";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "email", [], "any", false, false, false, 33), "html", null, true);
            yield "</td>
                <td>";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "symptoms", [], "any", false, false, false, 34), 0, 40) . "..."), "html", null, true);
            yield "</td>
                <td>";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "appointmentTime", [], "any", false, false, false, 35), "Y-m-d H:i"), "html", null, true);
            yield "</td>

                <td>
                    ";
            // line 38
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "status", [], "any", false, false, false, 38) == "PENDING")) {
                // line 39
                yield "                        <span class=\"badge bg-warning text-dark\">Pending</span>
                    ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 40
$context["appo"], "status", [], "any", false, false, false, 40) == "APPROVED")) {
                // line 41
                yield "                        <span class=\"badge bg-primary\">Approved</span>
                    ";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source,             // line 42
$context["appo"], "status", [], "any", false, false, false, 42) == "CONFIRMED")) {
                // line 43
                yield "                        <span class=\"badge bg-success\">Confirmed</span>
                    ";
            } else {
                // line 45
                yield "                        <span class=\"badge bg-secondary\">Unknown</span>
                    ";
            }
            // line 47
            yield "                </td>

                <td>
                    ";
            // line 50
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "doctor", [], "any", false, false, false, 50)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 51
                yield "                        ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "doctor", [], "any", false, false, false, 51), "firstname", [], "any", false, false, false, 51), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "doctor", [], "any", false, false, false, 51), "lastname", [], "any", false, false, false, 51), "html", null, true);
                yield "
                    ";
            } else {
                // line 53
                yield "                        <em>Not assigned</em>
                    ";
            }
            // line 55
            yield "                </td>

                <td>
                    ";
            // line 59
            yield "                    ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "status", [], "any", false, false, false, 59) == "PENDING")) {
                // line 60
                yield "                        <form action=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_appointments_assign", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "id", [], "any", false, false, false, 60)]), "html", null, true);
                yield "\" 
                              method=\"post\" class=\"d-flex mb-2\">

                            <select name=\"doctor_id\" class=\"form-select me-2\" required>
                                <option value=\"\">Select doctor</option>

                            ";
                // line 66
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["doctors"]) || array_key_exists("doctors", $context) ? $context["doctors"] : (function () { throw new RuntimeError('Variable "doctors" does not exist.', 66, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["doctor"]) {
                    // line 67
                    yield "                                <option value=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["doctor"], "id", [], "any", false, false, false, 67), "html", null, true);
                    yield "\">
                                    ";
                    // line 68
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["doctor"], "firstname", [], "any", false, false, false, 68), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["doctor"], "lastname", [], "any", false, false, false, 68), "html", null, true);
                    yield " (";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["doctor"], "speciality", [], "any", false, false, false, 68), "html", null, true);
                    yield ")
                                </option>
                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['doctor'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 71
                yield "
                            </select>

                            <button class=\"btn btn-primary btn-sm\">Assign</button>
                        </form>
                    ";
            }
            // line 77
            yield "
                    ";
            // line 79
            yield "                    ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "status", [], "any", false, false, false, 79) == "APPROVED")) {
                // line 80
                yield "                        <form action=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_appointments_confirm", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "id", [], "any", false, false, false, 80)]), "html", null, true);
                yield "\" method=\"post\">
                            <button class=\"btn btn-success btn-sm\">Confirm & Notify</button>
                        </form>
                    ";
            }
            // line 84
            yield "
                    ";
            // line 85
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["appo"], "status", [], "any", false, false, false, 85) == "CONFIRMED")) {
                // line 86
                yield "                        <span class=\"text-success\">✔ Email Sent</span>
                    ";
            }
            // line 88
            yield "                </td>
            </tr>

        ";
            $context['_iterated'] = true;
        }
        // line 91
        if (!$context['_iterated']) {
            // line 92
            yield "            <tr>
                <td colspan=\"8\" class=\"text-center py-4\">No appointment requests found.</td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['appo'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 96
        yield "        </tbody>
    </table>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/appointments/index.html.twig";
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
        return array (  277 => 96,  268 => 92,  266 => 91,  259 => 88,  255 => 86,  253 => 85,  250 => 84,  242 => 80,  239 => 79,  236 => 77,  228 => 71,  215 => 68,  210 => 67,  206 => 66,  196 => 60,  193 => 59,  188 => 55,  184 => 53,  176 => 51,  174 => 50,  169 => 47,  165 => 45,  161 => 43,  159 => 42,  156 => 41,  154 => 40,  151 => 39,  149 => 38,  143 => 35,  139 => 34,  135 => 33,  129 => 32,  125 => 31,  122 => 30,  117 => 29,  99 => 13,  90 => 11,  85 => 10,  76 => 8,  72 => 7,  67 => 4,  57 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block body %}
<div class=\"container mt-4\">
    <h2 class=\"mb-4\">Appointment Requests</h2>

    {% for message in app.flashes('success') %}
        <div class=\"alert alert-success\">{{ message }}</div>
    {% endfor %}
    {% for message in app.flashes('error') %}
        <div class=\"alert alert-danger\">{{ message }}</div>
    {% endfor %}

    <table class=\"table table-bordered table-striped\">
        <thead>
            <tr>
                <th>#ID</th>
                <th>Patient</th>
                <th>Email</th>
                <th>Symptoms</th>
                <th>Preferred Date</th>
                <th>Status</th>
                <th>Assigned Doctor</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        {% for appo in appointments %}
            <tr>
                <td>{{ appo.id }}</td>
                <td>{{ appo.firstname }} {{ appo.lastname }}</td>
                <td>{{ appo.email }}</td>
                <td>{{ appo.symptoms|slice(0,40) ~ '...' }}</td>
                <td>{{ appo.appointmentTime|date('Y-m-d H:i') }}</td>

                <td>
                    {% if appo.status == 'PENDING' %}
                        <span class=\"badge bg-warning text-dark\">Pending</span>
                    {% elseif appo.status == 'APPROVED' %}
                        <span class=\"badge bg-primary\">Approved</span>
                    {% elseif appo.status == 'CONFIRMED' %}
                        <span class=\"badge bg-success\">Confirmed</span>
                    {% else %}
                        <span class=\"badge bg-secondary\">Unknown</span>
                    {% endif %}
                </td>

                <td>
                    {% if appo.doctor %}
                        {{ appo.doctor.firstname }} {{ appo.doctor.lastname }}
                    {% else %}
                        <em>Not assigned</em>
                    {% endif %}
                </td>

                <td>
                    {# ASSIGN DOCTOR BUTTON #}
                    {% if appo.status == 'PENDING' %}
                        <form action=\"{{ path('admin_appointments_assign', {id: appo.id}) }}\" 
                              method=\"post\" class=\"d-flex mb-2\">

                            <select name=\"doctor_id\" class=\"form-select me-2\" required>
                                <option value=\"\">Select doctor</option>

                            {% for doctor in doctors %}
                                <option value=\"{{ doctor.id }}\">
                                    {{ doctor.firstname }} {{ doctor.lastname }} ({{ doctor.speciality }})
                                </option>
                            {% endfor %}

                            </select>

                            <button class=\"btn btn-primary btn-sm\">Assign</button>
                        </form>
                    {% endif %}

                    {# CONFIRM BUTTON #}
                    {% if appo.status == 'APPROVED' %}
                        <form action=\"{{ path('admin_appointments_confirm', {id: appo.id}) }}\" method=\"post\">
                            <button class=\"btn btn-success btn-sm\">Confirm & Notify</button>
                        </form>
                    {% endif %}

                    {% if appo.status == 'CONFIRMED' %}
                        <span class=\"text-success\">✔ Email Sent</span>
                    {% endif %}
                </td>
            </tr>

        {% else %}
            <tr>
                <td colspan=\"8\" class=\"text-center py-4\">No appointment requests found.</td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
</div>
{% endblock %}
", "admin/appointments/index.html.twig", "D:\\Fac\\Ing\\1ere\\S1\\Web\\medical\\templates\\admin\\appointments\\index.html.twig");
    }
}
