# Requisitos Funcionais (RFs) do SisProt

## Objetivo

Consolidar os requisitos funcionais do sistema em tres categorias:

- RFs implementadas
- RFs faltantes
- RFs para melhoria evolutiva

---

## 1. RFs implementadas

### RF-001 - Autenticacao de usuario interno
Status: Implementada
Descricao: O sistema deve permitir login com email e senha para acesso ao painel interno.

### RF-002 - Encerramento de sessao
Status: Implementada
Descricao: O sistema deve permitir logout do usuario autenticado.

### RF-003 - Cadastro de processo
Status: Implementada
Descricao: O sistema deve permitir cadastrar processo com nome do interessado, CPF, assunto e setor inicial.

### RF-004 - Validacao de CPF
Status: Implementada
Descricao: O sistema deve validar o CPF informado antes de permitir o cadastro do processo.

### RF-005 - Geracao de numero de protocolo
Status: Implementada
Descricao: O sistema deve gerar numero de protocolo unico no formato ano.mes.sequencial.

### RF-006 - Listagem de processos ativos
Status: Implementada
Descricao: O sistema deve listar os processos nao removidos logicamente no painel interno.

### RF-007 - Tramitacao de processo
Status: Implementada
Descricao: O sistema deve permitir tramitar processo para outro setor com despacho.

### RF-008 - Registro de historico de tramitacao
Status: Implementada
Descricao: O sistema deve registrar historico com origem, destino, despacho, usuario, IP e user agent.

### RF-009 - Consulta publica por CPF
Status: Implementada
Descricao: O sistema deve permitir consulta publica por CPF retornando dados nao sensiveis do processo.

### RF-010 - Remocao logica (soft delete)
Status: Implementada (camada de modelo)
Descricao: O sistema deve marcar processos como removidos logicamente por meio de deleted_at.

### RF-011 - Auditoria de eventos
Status: Implementada
Descricao: O sistema deve registrar eventos de negocio e autenticacao em log da aplicacao.

---

## 2. RFs faltantes

### RF-012 - Interface para exclusao logica de processo
Status: Pendente
Descricao: O sistema deve disponibilizar acao no painel para executar soft delete de processo.

### RF-013 - Visualizacao de historico por processo
Status: Pendente
Descricao: O sistema deve permitir visualizar, no painel, todas as tramitacoes de um processo.

### RF-014 - Finalizacao formal de processo
Status: Pendente
Descricao: O sistema deve permitir alterar status para finalizado por acao explicita e controlada.

### RF-015 - Pesquisa e filtros no painel
Status: Pendente
Descricao: O sistema deve permitir buscar processos por protocolo, CPF, status, setor e periodo.

### RF-016 - Edicao de processo
Status: Pendente
Descricao: O sistema deve permitir editar campos autorizados de processos abertos.

### RF-017 - Gestao de usuarios
Status: Pendente
Descricao: O sistema deve permitir cadastro, ativacao, inativacao e atualizacao de usuarios internos.

### RF-018 - Gestao de setores
Status: Pendente
Descricao: O sistema deve permitir cadastro e manutencao de setores por usuario autorizado.

### RF-019 - Recuperacao de senha
Status: Pendente
Descricao: O sistema deve permitir processo seguro de recuperacao de senha.

### RF-020 - Mensagens de erro por regra de negocio
Status: Pendente
Descricao: O sistema deve apresentar mensagens especificas para cada erro de validacao/processamento.

---

## 3. RFs para melhoria do sistema

### RF-021 - Controle de permissao por perfil
Prioridade: Alta
Descricao: Implementar papeis (admin, protocolo, setor, consulta) com autorizacao por funcionalidade.

### RF-022 - Painel de indicadores
Prioridade: Alta
Descricao: Exibir metricas de processos por status, setor, tempo medio e gargalos.

### RF-023 - Notificacoes de tramitacao
Prioridade: Media
Descricao: Notificar setor de destino ao receber nova tramitacao.

### RF-024 - Exportacao de relatorios
Prioridade: Media
Descricao: Permitir exportacao em PDF/CSV de consultas e historicos.

### RF-025 - SLA e alertas de prazo
Prioridade: Media
Descricao: Definir prazo por tipo de processo e alertar atrasos.

### RF-026 - Consulta publica por protocolo
Prioridade: Media
Descricao: Permitir consulta publica tambem por numero de protocolo.

### RF-027 - API interna para integracoes
Prioridade: Media
Descricao: Expor endpoints autenticados para integracao com outros sistemas institucionais.

### RF-028 - Trilhas de auditoria em tabela dedicada
Prioridade: Alta
Descricao: Persistir auditoria em tabela de banco para consulta estruturada e relatorios.

### RF-029 - Assinatura e despacho padronizado
Prioridade: Baixa
Descricao: Incluir templates de despacho e assinatura digital do responsavel.

### RF-030 - Dashboard de historico do processo
Prioridade: Media
Descricao: Exibir linha do tempo completa do processo com transicoes e responsaveis.

---

## 4. Sugestao de priorizacao

Fase 1 (essencial): RF-012, RF-013, RF-014, RF-015, RF-021

Fase 2 (governanca e operacao): RF-017, RF-018, RF-022, RF-028

Fase 3 (maturidade institucional): RF-023, RF-024, RF-025, RF-027, RF-030
