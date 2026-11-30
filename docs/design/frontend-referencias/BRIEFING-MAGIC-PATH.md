# Briefing — redesign do frontend do AgentOS

## Objetivo

Propor uma experiência visual mais agradável, clara e convidativa para o tutor de conversação do AgentOS, em computador e celular. Usar as capturas desta pasta para entender o produto existente, não como obrigação de copiar a estética atual. A primeira entrega deve explorar a direção visual do tutor; a administração do WordPress fica para uma fase posterior.

## Contexto e estrutura

O tutor é apresentado em uma página WordPress e permite iniciar uma conversa com um agente de voz, acompanhar a transcrição, pausar e retomar, salvar e consultar conversas anteriores e feedback. A barra lateral apresenta o histórico e o acesso à sessão atual ou a uma nova conversa. A área principal contém identificação da sessão, estado, transcrição, feedback quando disponível e controles inferiores. A imagem e outros dados podem variar conforme o tutor.

O plugin também oferece três modos de interação: **Voice**, **Text only** e **Voice + Text (both)**. No modo de texto há entrada e envio de mensagens, com ditado quando disponível. No modo combinado, entrada de texto e voz coexistem. Esses modos são configurações do tutor; não presumir que exista um seletor de modo para o aluno.

## Escopo da primeira proposta

1. Tela de sessão pronta com barra lateral fechada e aberta, em computador e celular.
2. Sessão em andamento com conversa alternada entre tutor e aluno, controles e indicação de estado.
3. Sessão pausada, com uma ação clara para continuar.
4. Sessão salva com transcrição e feedback legível, em ambas as larguras.
5. Estados complementares para carregamento, feedback ainda indisponível e erro recuperável.
6. Variações de **Text only** e **Voice + Text**, em computador e celular: composição e envio de mensagens, resposta em andamento e controles específicos de cada modo.

As referências reais cobrem sessão pronta e histórico nos três modos, além de sessões anteriores em voz e no modo combinado. As capturas de texto mostram histórico vazio; os estados de interação em andamento ainda não foram capturados e devem ser tratados como hipóteses.

## Requisitos de experiência

- Preservar todas as funções e os estados atuais; não transformar uma ação existente em elemento decorativo.
- Deixar clara a ação principal e diferenciar iniciar, pausar, continuar, parar e salvar conforme o estado real.
- No modo texto, dar espaço ao campo de escrita e ao envio; no combinado, acomodar texto e controles de voz sem apagar mensagens ainda não enviadas. Prever o ditado somente onde estiver disponível.
- Manter transcrição e feedback acessíveis, inclusive em textos longos. Quando a conversa cresce, acompanhar o final automaticamente; se a pessoa rolar para cima, respeitar sua posição e retomar o acompanhamento quando voltar ao final.
- No celular, manter os controles junto à parte inferior disponível, respeitar áreas seguras e barras do navegador, sem cobrir o fim do feedback. A área de conteúdo deve continuar rolável.
- Garantir legibilidade, contraste, foco de teclado, rótulos acessíveis e alvos de toque confortáveis.
- Prever ausência de histórico, carregamento, estados desabilitados e mensagens de erro sem depender apenas de cor.
- Não incluir a barra de administrador do WordPress no design do produto.

## Entrega sugerida

Explorar uma direção visual coerente com cores, tipografia, espaçamentos e componentes reutilizáveis. Apresentar primeiro as telas principais de desktop e mobile, incluindo a barra lateral e o feedback. Identificar decisões ainda abertas e interações que precisam ser validadas antes da implementação. Usar nomes e conteúdo fictícios nos mockups compartilhados.

## Limites

Este é um trabalho de design: não alterar o plugin, o site ou dados de sessões nesta fase. As imagens são referências de um ambiente de teste autenticado e devem ser revisadas antes de compartilhamento externo.
