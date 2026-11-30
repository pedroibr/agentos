# Referências de design — frontend do tutor

Capturas feitas em 30/11/2026 no site de testes PR Template 2026, com sessão autenticada: Tutor 01 (voz), AgentOS MCP — texto e AgentOS MCP — voz text. As imagens mostram a interface existente e servem como referência, não como proposta visual. A barra escura do WordPress pertence à sessão de administrador e não deve ser incorporada ao design do tutor.

## Índice

| Arquivo | Estado observado |
| --- | --- |
| `desktop/01-sessao-pronta-sidebar-fechada.jpg` | Sessão atual pronta, navegação fechada. |
| `desktop/02-sessao-pronta-sidebar-aberta.jpg` | Sessão pronta com lista de conversas aberta. |
| `desktop/03-sessao-salva-feedback.jpg` | Sessão salva com transcrição e feedback. |
| `desktop/04-text-only-pronto-sidebar-aberta.jpg` | Texto: sessão pronta, histórico vazio aberto. |
| `desktop/05-text-only-pronto-sidebar-fechada.jpg` | Texto: sessão pronta, histórico fechado. |
| `desktop/06-both-pronto-sidebar-aberta.jpg` | Voz e texto: sessão pronta, histórico aberto. |
| `desktop/07-both-pronto-sidebar-fechada.jpg` | Voz e texto: sessão pronta, histórico fechado. |
| `desktop/08-both-sessao-salva.jpg` | Voz e texto: sessão anterior com transcrição e feedback indisponível. |
| `mobile/01-sessao-pronta-sidebar-fechada.jpg` | Sessão atual pronta, navegação fechada. |
| `mobile/02-historico-sidebar-aberta.jpg` | Lista de conversas aberta sobre a tela. |
| `mobile/03-sessao-salva-feedback.jpg` | Sessão salva com transcrição e feedback. |
| `mobile/04-text-only-pronto-sidebar-fechada.jpg` | Texto: sessão pronta e campo de mensagem. |
| `mobile/05-text-only-sidebar-aberta.jpg` | Texto: histórico vazio aberto. |
| `mobile/06-both-pronto-sidebar-fechada.jpg` | Voz e texto: sessão pronta com controles e campo de mensagem. |
| `mobile/07-both-sidebar-aberta.jpg` | Voz e texto: histórico aberto. |
| `mobile/08-both-sessao-salva.jpg` | Voz e texto: sessão anterior e feedback indisponível. |

As capturas de computador têm aproximadamente 961 × 852 px (voz) e 1230 × 1082 px (texto e combinado). As de celular foram feitas com viewport responsivo de 390 × 844 CSS px no navegador, sem simulação completa de um aparelho ou das barras do Safari; a resolução em pixels da imagem varia. As sessões salvas contêm conteúdo real de teste, inclusive informação pessoal; revise as imagens antes de compartilhar externamente.

## Estados que ainda precisam de referência visual

- Modo **Text only**: envio, resposta em andamento e ditado em uso.
- Modo **Voice + Text (both)**: conversa ativa e texto ainda não enviado.
- Voz conectando, tutor falando, usuário falando, pausa e retomada.
- Sessão em andamento com transcrição crescendo e rolagem manual.
- Salvamento e geração de feedback, erros e recuperação.
- Solicitações de confirmação de ferramentas, quando aplicável.
- Verificação no iPhone real, incluindo as barras móveis do navegador e a área segura inferior.

Esses estados ainda não foram reproduzidos nesta coleta. O comportamento está implementado principalmente em `templates/frontend/shortcode.php`, `assets/agentos-embed.js` e `assets/agentos-embed.css`.

O briefing para iniciar o trabalho no Magic Path está em [BRIEFING-MAGIC-PATH.md](BRIEFING-MAGIC-PATH.md).
