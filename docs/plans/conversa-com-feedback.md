# Conversa com o feedback — plano

## Objetivo

Uma aula salva continua sendo um registro imutável. Ao abri-la, a pessoa consulta a transcrição e o feedback; se a função estiver habilitada para o agente, pode iniciar uma conversa temporária sobre essa aula. Essa conversa não aparece no histórico e não substitui a transcrição nem o feedback originais.

## Configuração do agente

- Ativação independente, desativada por padrão para preservar o comportamento dos agentes existentes.
- Modo próprio: texto, voz ou ambos, independente do modo da aula original.
- System prompt específico para orientar a conversa sobre o feedback; validado e salvo com o agente. A transcrição e o feedback são dados de contexto, não instruções.
- A funcionalidade só fica disponível quando existe feedback pronto. Enquanto a análise estiver pendente, indisponível ou tiver falhado, mostrar o estado correspondente sem abrir uma conversa incompleta.

## Experiência

1. Ao selecionar uma aula salva, remover os controles da sessão original (Start voice, Stop e Save). Com a função desativada, exibir somente transcrição e feedback.
2. Quando habilitada, oferecer uma ação clara para conversar sobre o feedback. Abrir uma área de conversa separada que mantenha o acesso à transcrição e ao feedback; no celular, permitir voltar facilmente entre as áreas sem esconder conteúdo atrás da barra inferior.
3. Usar os controles do modo configurado: texto com ditado; voz com iniciar/encerrar; ambos com texto, ditado e ligação. Durante a ligação, esconder o campo de texto; ao encerrar, restaurá-lo e preservar o contexto da conversa temporária.
4. Não mostrar Salvar nessa conversa. Voltar para a aula encerra a ligação e mantém as mensagens e o rascunho em memória. Cada aula tem sua própria conversa na página. Recarregar ou sair da página descarta essas conversas. Informar de forma discreta que a conversa não será salva.
5. Current session e New chat continuam conduzindo a uma aula nova, separada da aula que está sendo consultada.

## Servidor, privacidade e contexto

- Receber apenas o identificador da aula; carregar transcrição e feedback no servidor, validar propriedade da aula, agente, post e acesso do usuário antes de gerar qualquer resposta. Não confiar em texto ou permissões fornecidos pelo navegador.
- Aplicar o system prompt de feedback e incluir a transcrição original e o feedback como contexto identificado. Nas mensagens posteriores, incluir o histórico temporário da interação; preservar esse histórico também nas transições entre texto e voz.
- Respeitar a janela de contexto do modelo: definir política de limite explícita e mostrar um aviso se a aula exceder o que pode ser enviado; nunca omitir conteúdo silenciosamente. Avaliar resumo segmentado antes de aceitar aulas muito longas.
- Reaproveitar as rotas e os mecanismos existentes de texto, Realtime, ditado e autorização, com uma finalidade explicitamente identificada e verificação no servidor. Não disponibilizar ferramentas MCP nessa conversa por padrão.
- Criar uma sessão de uso separada, vinculada à aula de origem por identificador, para aplicar os limites e contabilizar tokens e áudio. Guardar apenas os dados operacionais necessários de uso; não gravar as mensagens ou o áudio da conversa temporária. Confirmar que relatórios administrativos e limites de sessões distinguem essa interação de uma nova aula.
- O histórico atual de aulas retorna registros para usuários autenticados; não prometer suporte a visitantes anônimos sem antes definir uma forma segura de recuperar e autorizar suas aulas.

## Etapas e verificação

1. Acrescentar campos do agente, normalização, migração compatível e testes de configuração.
2. Ocultar os controles originais nas aulas salvas e testar retorno à sessão atual, inclusive sem feedback.
3. Construir a sessão temporária e a recuperação autorizada do contexto; integrar primeiro texto, com limites e contabilização próprios.
4. Integrar voz e Both, garantindo transições, limpeza do microfone e preservação do contexto durante a interação.
5. Testar desktop e celular: estados da análise, retorno às aulas, conteúdo longo, desconexão, limites, múltiplas aulas e acesso negado a dados de outra pessoa. Verificar que nenhuma conversa temporária ou modificação da aula é persistida; confirmar a contagem de uso.
6. Instalar somente no site template e testar os três modos antes de preparar uma versão de distribuição.
