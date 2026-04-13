<?php

namespace App\Support;

class MensagemSistema
{
    public const ACESSO_NEGADO = 'Voce nao tem permissao para executar esta acao.';
    public const CPF_INVALIDO = 'CPF invalido. Verifique e tente novamente.';
    public const PROTOCOLO_INVALIDO = 'Numero de protocolo invalido. Use o formato YYYY.MM.NNNN.';
    public const SETOR_INVALIDO = 'Setor informado e invalido ou esta inativo.';
    public const PROCESSO_NAO_EDITAVEL = 'Somente processos com status aberto podem ser editados.';
    public const PROCESSO_REMOVIDO = 'Nao e possivel executar esta acao em processo removido logicamente.';
    public const TOKEN_INVALIDO = 'Token invalido ou expirado.';
    public const OPERACAO_SUCESSO = 'Operacao realizada com sucesso.';
}
