@extends('layouts.app')

@section('title', 'Página Inicial')

@section('content')
  <div class="hero">
    <h1 class="display-4">Bem-vindo à EduTech Academy</h1>
    <p class="lead">Transformando o futuro através da educação e tecnologia.</p>
    <a href="{{ url('/contato') }}" class="btn btn-primary btn-lg">Fale Conosco</a>
  </div>

  <section class="py-5">
    <div class="container text-center">
      <h2>Quem Somos</h2>
      <p class="mb-4">
        Fundada em 2015 por Ana Ribeiro e Carlos Mendes, a <strong>EduTech Academy</strong> nasceu com o propósito de modernizar a forma como as instituições educacionais gerenciam seus alunos.
        Combinando experiência em educação e tecnologia, criamos um sistema de cadastro de alunos simples, eficaz e seguro.
      </p>

      <div class="row">
        <div class="col-md-6 mb-4">
          <h3>Ana Ribeiro</h3>
          <p>Pedagoga com mais de 20 anos de experiência em gestão escolar. Responsável pela visão educacional da plataforma.</p>
        </div>
        <div class="col-md-6 mb-4">
          <h3>Carlos Mendes</h3>
          <p>Desenvolvedor full stack e especialista em bancos de dados. Cuida da parte técnica e inovação da empresa.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-light py-5">
    <div class="container text-center">
      <h2>Nossa História</h2>
      <p>
        Começamos pequenos, atendendo escolas locais no interior de São Paulo. Com dedicação e resultados comprovados, nossa solução
        rapidamente se espalhou por todo o Brasil. Hoje, atendemos mais de 120 instituições, sempre com foco na excelência e no atendimento personalizado.
      </p>
    </div>
  </section>

  <section class="py-5">
    <div class="container text-center">
      <h2>O que fazemos</h2>
      <p class="mb-4">
        Nossa plataforma de cadastro de alunos facilita o gerenciamento escolar, desde a matrícula até o histórico acadêmico.
      </p>

      <div class="row">
        <div class="col-md-4 mb-4">
          <h3>Cadastro Inteligente</h3>
          <p>Criação rápida e segura de cadastros com integração a bases de dados e exportação em diversos formatos.</p>
        </div>
        <div class="col-md-4 mb-4">
          <h3>Relatórios Dinâmicos</h3>
          <p>Geração de relatórios personalizados para acompanhar desempenho, frequência e progresso dos alunos.</p>
        </div>
        <div class="col-md-4 mb-4">
          <h3>Suporte Humanizado</h3>
          <p>Equipe pronta para te ajudar em todas as etapas. Atendimento via WhatsApp, e-mail ou telefone.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-light py-5">
    <div class="container text-center">
      <h2>Missão e Visão</h2>
      <p><strong>Missão:</strong> Apoiar instituições de ensino com soluções tecnológicas que otimizam processos e promovem a educação de qualidade.</p>
      <p><strong>Visão:</strong> Ser referência nacional em sistemas educacionais até 2030.</p>
    </div>
  </section>
@endsection
