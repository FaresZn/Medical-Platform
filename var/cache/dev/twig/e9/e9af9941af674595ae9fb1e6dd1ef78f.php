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

/* appointment/request.html.twig */
class __TwigTemplate_709b6484b62ed0882a57a5e62cad85a0 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "appointment/request.html.twig"));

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

        yield "Prendre un rendez-vous";
        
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

    <!-- Title -->
    <div class=\"text-center mb-5\">
        <h1 class=\"fw-bold\" style=\"color:#0a3d62;\">Prendre un rendez-vous médical</h1>
        <p class=\"text-muted\">
            Remplissez le formulaire ci-dessous et vous recevrez une confirmation par email.
        </p>
    </div>

    <!-- Form Card -->
    <div class=\"card shadow-lg border-0 rounded-4 p-4 mx-auto\" style=\"max-width: 850px;\">
        
        ";
        // line 19
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), 'form_start');
        yield "

        <div class=\"row g-3\">

            <!-- Firstname -->
            <div class=\"col-md-6\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-user text-primary me-1\"></i> Prénom
                </label>
                ";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 28, $this->source); })()), "firstname", [], "any", false, false, false, 28), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
            </div>

            <!-- Lastname -->
            <div class=\"col-md-6\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-user text-primary me-1\"></i> Nom
                </label>
                ";
        // line 36
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 36, $this->source); })()), "lastname", [], "any", false, false, false, 36), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
            </div>

            <!-- Birthday -->
            <div class=\"col-md-6\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-calendar text-primary me-1\"></i> Date de naissance
                </label>
                ";
        // line 44
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 44, $this->source); })()), "dateOfBirth", [], "any", false, false, false, 44), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
            </div>

            <!-- CNAM -->
            <div class=\"col-md-6\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-id-card text-primary me-1\"></i> Numéro CNAM
                </label>
                ";
        // line 52
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 52, $this->source); })()), "CNAMNumber", [], "any", false, false, false, 52), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
            </div>

            <!-- Email -->
            <div class=\"col-12\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-envelope text-primary me-1\"></i> Adresse Email
                </label>
                ";
        // line 60
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 60, $this->source); })()), "email", [], "any", false, false, false, 60), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
            </div>

            <!-- Symptoms -->
            <div class=\"col-12\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-stethoscope text-primary me-1\"></i> Symptômes
                </label>
                ";
        // line 68
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 68, $this->source); })()), "symptoms", [], "any", false, false, false, 68), 'widget', ["attr" => ["class" => "form-control form-control-lg", "rows" => 4]]);
        yield "
            </div>

            <!-- Appointment Time -->
            <div class=\"col-12\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-clock text-primary me-1\"></i> Date & heure du rendez-vous souhaité
                </label>
                ";
        // line 76
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 76, $this->source); })()), "appointmentTime", [], "any", false, false, false, 76), 'widget', ["attr" => ["class" => "form-control form-control-lg"]]);
        yield "
            </div>

        </div>

        <!-- Submit Button -->
        <div class=\"text-end mt-4\">
            <button class=\"btn btn-primary btn-lg px-4 rounded-pill\">
                <i class=\"fas fa-paper-plane me-2\"></i>
                Envoyer la demande
            </button>
        </div>

        ";
        // line 89
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 89, $this->source); })()), 'form_end');
        yield "

    </div>
</div>

<!-- Optional: extra styling -->
<style>
    .form-label {
        font-size: 15px;
    }
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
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
        return "appointment/request.html.twig";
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
        return array (  194 => 89,  178 => 76,  167 => 68,  156 => 60,  145 => 52,  134 => 44,  123 => 36,  112 => 28,  100 => 19,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Prendre un rendez-vous{% endblock %}

{% block body %}
<div class=\"container py-5\">

    <!-- Title -->
    <div class=\"text-center mb-5\">
        <h1 class=\"fw-bold\" style=\"color:#0a3d62;\">Prendre un rendez-vous médical</h1>
        <p class=\"text-muted\">
            Remplissez le formulaire ci-dessous et vous recevrez une confirmation par email.
        </p>
    </div>

    <!-- Form Card -->
    <div class=\"card shadow-lg border-0 rounded-4 p-4 mx-auto\" style=\"max-width: 850px;\">
        
        {{ form_start(form) }}

        <div class=\"row g-3\">

            <!-- Firstname -->
            <div class=\"col-md-6\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-user text-primary me-1\"></i> Prénom
                </label>
                {{ form_widget(form.firstname, { 'attr': {'class':'form-control form-control-lg'} }) }}
            </div>

            <!-- Lastname -->
            <div class=\"col-md-6\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-user text-primary me-1\"></i> Nom
                </label>
                {{ form_widget(form.lastname, { 'attr': {'class':'form-control form-control-lg'} }) }}
            </div>

            <!-- Birthday -->
            <div class=\"col-md-6\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-calendar text-primary me-1\"></i> Date de naissance
                </label>
                {{ form_widget(form.dateOfBirth, { 'attr': {'class':'form-control form-control-lg'} }) }}
            </div>

            <!-- CNAM -->
            <div class=\"col-md-6\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-id-card text-primary me-1\"></i> Numéro CNAM
                </label>
                {{ form_widget(form.CNAMNumber, { 'attr': {'class':'form-control form-control-lg'} }) }}
            </div>

            <!-- Email -->
            <div class=\"col-12\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-envelope text-primary me-1\"></i> Adresse Email
                </label>
                {{ form_widget(form.email, { 'attr': {'class':'form-control form-control-lg'} }) }}
            </div>

            <!-- Symptoms -->
            <div class=\"col-12\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-stethoscope text-primary me-1\"></i> Symptômes
                </label>
                {{ form_widget(form.symptoms, { 'attr': {'class':'form-control form-control-lg', 'rows':4} }) }}
            </div>

            <!-- Appointment Time -->
            <div class=\"col-12\">
                <label class=\"form-label fw-semibold\">
                    <i class=\"fas fa-clock text-primary me-1\"></i> Date & heure du rendez-vous souhaité
                </label>
                {{ form_widget(form.appointmentTime, { 'attr': {'class':'form-control form-control-lg'} }) }}
            </div>

        </div>

        <!-- Submit Button -->
        <div class=\"text-end mt-4\">
            <button class=\"btn btn-primary btn-lg px-4 rounded-pill\">
                <i class=\"fas fa-paper-plane me-2\"></i>
                Envoyer la demande
            </button>
        </div>

        {{ form_end(form) }}

    </div>
</div>

<!-- Optional: extra styling -->
<style>
    .form-label {
        font-size: 15px;
    }
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
    }
</style>

{% endblock %}
", "appointment/request.html.twig", "D:\\Fac\\Ing\\1ere\\S1\\Web\\medical\\templates\\appointment\\request.html.twig");
    }
}
