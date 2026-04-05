<?php

//////////////////////////////////////////////////////////////////////////////////////////////////////
//                                             TRAVIANZ                                             //
//            Only for advanced users, do not edit if you dont know what are you doing!             //
//                                Made by: Dzoki & Dixie (TravianZ)                                 //
//                              - TravianZ = Travian Clone Project -                                //
//                                 DO NOT REMOVE COPYRIGHT NOTICE!                                  //
//                                Adding tasks, constructions and artefact  by: Armando             //
//                                Modified , added , fixed , implementd  by: Shadow and ronix       //
//////////////////////////////////////////////////////////////////////////////////////////////////////
									//                         //
									//         ENGLISH         //
									//      Author: Dzoki      //
									//     Adding: Armando     //
									/////////////////////////////

//MAIN MENU
define('TRIBE1', 'Romanos');
define('TRIBE2', 'Teutões');
define('TRIBE3', 'Gauleses');
define('TRIBE4', 'Natureza');
define('TRIBE5', 'Natares');
define('TRIBE6', 'Monstros');

define('HOME', 'Página inicial');
define('INSTRUCT', 'Instruções');
define('ADMIN_PANEL', 'Painel de administração');
define('MH_PANEL', 'Painel Multihunter');
define('MASS_MESSAGE', 'Mensagem em massa');
define('LOGOUT', 'Sair');
define('PROFILE', 'Perfil');
define('SUPPORT', 'Apoiar');
define('UPDATE_T_10', 'Atualizar os 10 principais');
define('SYSTEM_MESSAGE', 'Mensagem do sistema');
define('TRAVIAN_PLUS', 'Travian <b><span class="plus_g">P</span><span class="plus_o">l</span><span class="plus_g">u</span><span class="plus_o">s</span></b>');
define('CONTACT', 'Contate-nos!');
define('GAME_RULES', 'Regras do jogo');

//MENU
define('REG', 'Cadastre-se');
define('FORUM', 'Fórum');
define('CHAT', 'Bater papo');
define('IMPRINT', 'Imprimir');
define('MORE_LINKS', 'Mais links');
define('TOUR', 'Passeio pelo jogo');


//ERRORS
define('USRNM_EMPTY', '(Nome de usuário vazio)');
define('USRNM_TAKEN', '(O nome já está em uso.)');
define('USRNM_SHORT', '(mín.'.USRNM_MIN_LENGTH.'figuras)');
define('USRNM_CHAR', '(Caracteres inválidos)');
define('PW_EMPTY', '(Senha vazia)');
define('PW_SHORT', '(mín.'.PW_MIN_LENGTH.'figuras)');
define('PW_INSECURE', '(Senha insegura. Escolha uma mais segura.)');
define('EMAIL_EMPTY', '(E-mail vazio)');
define('EMAIL_INVALID', '(Endereço de e-mail inválido)');
define('EMAIL_TAKEN', '(E-mail já está em uso)');
define('TRIBE_EMPTY', '<li>Escolha uma tribo.</li>');
define('AGREE_ERROR', '<li>Você precisa concordar com as regras do jogo e os termos e condições gerais para se registrar.</li>');
define('LOGIN_USR_EMPTY', 'Digite o nome.');
define('LOGIN_PASS_EMPTY', 'Digite a senha.');
define('EMAIL_ERROR', 'O e-mail não corresponde ao existente');
define('PASS_MISMATCH', 'As senhas não coincidem');
define('ALLI_OWNER', 'Por favor indique um proprietário da aliança antes de excluir');
define('SIT_ERROR', 'Sitter já definido ou jogador não encontrado');
define('USR_NT_FOUND', 'O nome não existe.');
define('LOGIN_PW_ERROR', 'A senha está errada.');
define('WEL_TOPIC', 'Dicas e informações úteis');
define('ATAG_EMPTY', 'Etiqueta vazia');
define('ANAME_EMPTY', 'Nome vazio');
define('ATAG_EXIST', 'Etiqueta obtida');
define('ANAME_EXIST', 'Nome escolhido');
define('ALREADY_ALLY_MEMBER', 'Você já está em uma aliança');
define('ALLY_TOO_LOW', 'Você deve ter uma embaixada de nível 3 ou superior');
define('USER_NOT_IN_YOUR_ALLY', 'Este usuário não está na sua aliança!');
define('CANT_EDIT_YOUR_PERMISSIONS', 'Você não pode editar suas próprias permissões!');
define('CANT_EDIT_LEADER_PERMISSIONS', 'As permissões do líder da aliança não podem ser editadas!');
define('NO_PERMISSION', 'Você não tem permissões suficientes!');
define('NAME_OR_DIPL_EMPTY', 'Nome ou diplomacia vazio');
define('ALLY_DOESNT_EXISTS', 'Aliança não existe');
define('CANNOT_INVITE_SAME_ALLY', 'Você não pode convidar sua própria aliança');
define('WRONG_DIPLOMACY', 'Escolha errada feita');
define('INVITE_ALREADY_SENT', 'Ou você já enviou um pacto para esta aliança, eles enviaram para a sua ou você já tem um pacto com eles');
define('INVITE_SENT', 'Convite enviado');
define('DECLARED_WAR_ON', 'declarou guerra a');
define('OFFERED_NON_AGGRESION_PACT_TO', 'ofereceu pacto de não agressão');
define('OFFERED_CONFED_TO', 'ofereceu uma confederação para');
define('ALLY_TOO_MUCH_PACTS', 'Ou você não pode oferecer mais pactos deste tipo ou esta aliança atingiu o limite para este tipo de pactos');
define('ALLY_PERMISSIONS_UPDATED', 'Permissões atualizadas');
define('ALLY_FORUM_LINK_UPDATED', 'Link do fórum atualizado');
define('NO_FORUMS_YET', 'Ainda não há fóruns.');
define('ALLY_USER_KICKED', 'foi expulso da aliança');
define('NOT_OPENED_YET', 'Servidor ainda não iniciado.');
define('REGISTER_CLOSED', 'O registro está fechado. Você não pode se registrar neste servidor.');
define('NAME_EMPTY', 'Por favor insira o nome');
define('NAME_NO_EXIST', 'Não há nenhum usuário com o nome');
define('ID_NO_EXIST', 'Não há usuário com o id');
define('SAME_NAME', 'Você não pode se convidar');
define('ALREADY_INVITED', 'já convidado');
define('ALREADY_IN_ALLY', 'já está nesta aliança');
define('ALREADY_IN_AN_ALLY', 'já está em uma aliança');
define('NAME_OR_TAG_CHANGED', 'Nome ou tag alterado');
define('VAC_MODE_WRONG_DAYS', 'Você inseriu um número errado de dias');

//COPYRIGHT
define('TRAVIAN_COPYRIGHT', 'TravianZ Clone do Travian 100%de código aberto.');

//BUILD.TPL
define('CUR_PROD', 'Produção atual');
define('NEXT_PROD', 'Produção em nível');
define('CONSTRUCT_BUILD', 'Construir edifício');

//DORF1
define('LUMBER', 'Madeira serrada');
define('CLAY', 'Argila');
define('IRON', 'Ferro');
define('CROP', 'Cortar');
define('LEVEL', 'Nível');
define('CROP_COM', CROP.'consumo');
define('PER_HR', 'por hora');
define('PRODUCTION', 'Produção');
define('CAPITAL1', 'Capital');
define('VILLAGES', 'Aldeias');
define('ANNOUNCEMENT', 'Anúncio');
define('GO2MY_VILLAGE', 'Vá para minha aldeia');
define('VILLAGE_CENTER', 'Centro da vila');
define('FINISH_GOLD', 'Concluir todos os pedidos de construção e pesquisa nesta vila imediatamente por 2 Ouros?');
define('WAITING_LOOP', '(loop de espera)');
define('CROP_NEGATIVE', 'Sua produção agrícola é negativa, você nunca alcançará a quantidade de recursos solicitados.');
define('HR', 'h.');
define('HRS', '(horas)');
define('DONE_AT', 'feito em');
define('CANCEL', 'cancelar');
define('LOYALTY', 'Lealdade');
define('CALCULATED_IN', 'Calculado em');
define('HI', 'HI');
define('P_IN', 'in');
define('MS', 'ms');
define('SERVER_TIME', 'Hora do servidor:');
define('REMAINING_GOLD', 'Ouro restante');

// HEADER && MENU && Messages && Reports
define('REPORTS', 'Relatórios');
define('MESSAGES', 'Mensagens');
define('PLUS_MENU', 'Menu mais');
define('LINKS', 'Ligações');
define('CANCEL_PROCESS', 'Cancelar processo');
define('ACCOUNT_DELETING', 'A conta será excluída em');
define('INBOX', 'Caixa de entrada');
define('WRITE', 'Escrever');
define('SENT', 'Enviado');
define('SEND', 'Enviar');
define('ARCHIVE', 'Arquivo');
define('NOTES', 'Notas');
define('SUBJECT', 'Assunto');
define('SENDER', 'Remetente');
define('RECIPIENT', 'Destinatário');
define('BACK', 'Voltar');
define('NEW', 'novo');
define('UNREAD', 'não lido');
define('NO_MESS', 'Não há mensagens disponíveis');
define('NO_MESS_IN_ARCHIVE', NO_MESS.'no arquivo');
define('NO_MESS_SENT', 'Não há mensagens enviadas disponíveis');
define('MESS_FOR_SUP', 'Mensagem para suporte');
define('MESS_FOR_MH', 'Mensagem para Multihunter');
define('SEND_AS_SUP', 'Enviar como suporte');
define('SEND_AS_MH', 'Enviar como Multihunter');
define('SAVE', 'Salvar');
define('ANSWER', 'Responder');
define('REPLY', 'Responder');
define('ADDRESSBOOK', 'Catálogo de endereços');
define('CLOSE_ADDRESSBOOK', 'Fechar catálogo de endereços');
define('ONLINE_S1', 'Agora on-line');
define('ONLINE_S2', 'Off-line');
define('ONLINE_S3', 'Últimos 3 dias');
define('ONLINE_S4', 'Últimos 7 dias');
define('ONLINE_S5', 'Inativo');
define('WAIT_FOR_CONFIRM', 'Aguarde confirmar');
define('CONFIRM', 'Confirmar');
define('WRITE_MESS_WARN', '<b>Aviso:</b> você não pode usar os valores <b>[message]</b> ou <b>[/message]</b> em sua mensagem porque isso pode causar problemas no sistema bbcode');
define('NO_REPORTS', 'Não há relatórios disponíveis');
define('ATTACKER', 'Atacante');
define('NATAR_COUNTERFORCE', 'Contraforça Natar');
define('FROM_THE_VILL', 'da aldeia');
define('CASUALTIES', 'Vítimas');
define('INFORMATION', 'Informação');
define('CARRY', 'carregar');
define('DEFENDER', 'Defensor');
define('VISITED', 'visitado');
define('HIS_TROOPS', 'tropas');
define('WISHES_YOU', 'te deseja');
define('X_MAS', 'Feliz Natal');
define('NEW_YEAR', 'Feliz Ano Novo');
define('EASTER', 'Feliz Páscoa');
if(!defined('PEACE')) define('PEACE', 'Paz');

define('GOLD', 'Ouro');
define('GOLD_IMG', '<img src="/img/x.gif" class="gold" alt="'.GOLD.'" title="'.GOLD.'">');

//QUEST
define('Q_CONTINUE', 'Continue com a próxima tarefa.');
define('Q_REWARD', 'Sua recompensa:');
define('Q_BUTN', 'tarefa completa');
define('Q0', 'Bem-vindo ao');
define('Q0_DESC', 'Pelo que vejo, você foi nomeado chefe desta pequena aldeia. Serei seu conselheiro nos primeiros dias e nunca sairei do seu lado (direito).');
define('Q0_OPT1', 'Para a primeira tarefa.');
define('Q0_OPT2', 'Olhe ao redor por conta própria.');
define('Q0_OPT3', 'Não jogue nenhuma tarefa.');

define('Q1', 'Tarefa 1: Lenhador');
define('Q1_DESC', 'Existem quatro florestas verdes ao redor da sua aldeia. Construa um lenhador em um deles. A madeira serrada é um recurso importante para nosso novo assentamento.');
define('Q1_ORDER', 'Ordem:</p>Construa um lenhador.');
define('Q1_RESP', 'Sim, assim você ganha mais madeira. Ajudei um pouco e concluí o pedido na hora.');
define('Q1_REWARD', 'Lenhador concluído instantaneamente.');

define('Q2', 'Tarefa 2: Cortar');
define('Q2_DESC', 'Agora seus súditos estão com fome de tanto trabalhar o dia todo. Amplie uma área cultivada para melhorar a qualidade dos seus assuntos. fornecer. Volte aqui quando a construção estiver concluída.');
define('Q2_ORDER', 'Ordem:</p>Estender uma área de cultivo.');
define('Q2_RESP', 'Muito bom. Agora seus súditos têm o suficiente para comer novamente...');
define('Q2_REWARD', 'Sua recompensa:</p>1 dia de Travian');

define('Q3', 'Tarefa 3: O nome da sua aldeia');
define('Q3_DESC', 'Por mais criativo que você seja, você pode dar à sua vila o nome definitivo.<br><br>Clique em &#39;perfil&#39; no menu à esquerda e selecione &#39;alterar perfil&#39;...');
define('Q3_ORDER', 'Ordem:</p>Mude o nome da sua aldeia para algo legal.');
define('Q3_RESP', 'Uau, um ótimo nome para sua aldeia. Podia ser o nome da minha aldeia!...');

define('Q4', 'Tarefa 4: Outros Jogadores');
define('Q4_DESC', 'In '.SERVER_NAME.'você joga junto com bilhões de outros jogadores. Clique em &#39;estatísticas&#39; no menu superior para procurar sua classificação e inseri-la aqui.');
define('Q4_ORDER', 'Ordem:</p>Procure sua classificação nas estatísticas e insira-a aqui.');
define('Q4_BUTN', 'tarefa completa');
define('Q4_RESP', 'Exatamente! Essa é a sua classificação.');

define('Q5', 'Tarefa 5: Duas Ordens de Construção');
define('Q5_DESC', 'Construa uma mina de ferro e um poço de argila. De ferro e barro nunca se pode ter o suficiente.');
define('Q5_ORDER', 'Ordem:</p><ul><li>Ampliar uma mina de ferro.</li><li>Ampliar um poço de argila.</li></ul>');
define('Q5_RESP', 'Como você notou, os pedidos de construção demoram bastante. O mundo de'.SERVER_NAME.'continuará girando mesmo se você estiver offline. Mesmo em alguns meses, haverá muitas coisas novas para você descobrir.<br><br>A melhor coisa a fazer é verificar ocasionalmente sua aldeia e dar aos seus súditos novas tarefas para fazer.');

define('Q6', 'Tarefa 6: Mensagens');
define('Q6_DESC', 'Você pode conversar com outros jogadores usando o sistema de mensagens. Enviei uma mensagem para você. Leia e volte aqui.<br><br>P.S. Não se esqueça: à esquerda os relatórios, à direita as mensagens.');
define('Q6_ORDER', 'Ordem:</p>Leia sua nova mensagem.');
define('Q6_RESP', 'Você recebeu? Muito bom.<br><br>Aqui está um pouco de ouro. Com Gold você pode fazer várias coisas, por ex. estenda seu no menu à esquerda.');
define('Q6_RESP1', '-Contabilize ou aumente sua produção de recursos. Para isso clique');
define('Q6_RESP2', 'no menu à esquerda.');
define('Q6_SUBJECT', 'Mensagem do capataz');
define('Q6_MESSAGE', 'Você será informado de que uma bela recompensa está esperando por você no capataz.<br><br>Dica: a mensagem foi gerada automaticamente. Uma resposta não é necessária.');

define('Q7', 'Tarefa 7: Um de cada!');
define('Q7_DESC', 'Agora devemos aumentar um pouco a produção de recursos. Construa um lenhador adicional, um poço de argila, uma mina de ferro e uma área agrícola adicional até o nível 1.');
define('Q7_ORDER', 'Ordem:</p>Estenda mais um bloco de cada recurso até o nível 1.');
define('Q7_RESP', 'Muito bom, ótimo desenvolvimento de produção de recursos.');

define('Q8', 'Tarefa 8: Enorme Exército!');
define('Q8_DESC', 'Agora tenho uma missão muito especial para você. Estou com fome. Dê-me 200 colheitas!<br><br>Em troca, tentarei organizar um enorme exército para proteger sua aldeia.');
define('Q8_ORDER', 'Ordem:</p>Envie 200 colheitas para o capataz.');
define('Q8_BUTN', 'Enviar colheita');
define('Q8_NOCROP', 'Não há colheita suficiente!');

define('Q9', 'Tarefa 9: Tudo para 1.');
define('Q9_DESC', 'No Travian há sempre algo para fazer! Enquanto você espera a chegada do enorme exército, agora devemos aumentar um pouco a produção de recursos. Estenda todos os seus blocos de recursos para o nível 1.');
define('Q9_ORDER', 'Ordem:</p>Estenda todos os blocos de recursos para o nível 1.');
define('Q9_RESP', 'Muito bem, sua produção de recursos simplesmente prospera.<br><br>Em breve poderemos começar a construir edifícios na vila.');

define('Q10', 'Tarefa 10: Pomba da Paz');
define('Q10_DESC', 'Nos primeiros dias após a inscrição você estará protegido contra ataques de outros jogadores. Você pode ver quanto tempo dura essa proteção adicionando o código <b>[#0]</b> ao seu perfil.');
define('Q10_ORDER', 'Ordem:</p>Escreva o código <b>[#0]</b> em seu perfil adicionando-o a um dos dois campos de descrição.');
define('Q10_RESP', 'Bom trabalho! Agora todos podem ver que grande guerreiro aproxima o mundo.');
define('Q10_REWARD', 'Sua recompensa:</p>2 dias de Travian');

define('Q11', 'Tarefa 11: Vizinhos!');
define('Q11_DESC', 'Ao seu redor, existem muitas aldeias diferentes. Um deles é nomeado.');
define('Q11_DESC1', 'Clique em &#39;mapa&#39; no menu do cabeçalho e procure essa aldeia. O nome dos seus vizinhos aldeias podem ser vistas ao passar o mouse sobre qualquer uma delas.');
define('Q11_ORDER', 'Ordem:</p>Procure as coordenadas de');
define('Q11_ORDER1', 'e insira-os aqui.');
define('Q11_RESP', 'Exatamente, aí');
define('Q11_RESP1', 'Aldeia! Tantos recursos quanto você chegar a esta aldeia. Bem, quase tanto...');
define('Q11_BUTN', 'tarefa completa');

define('Q12', 'Tarefa 12: Cranny');
define('Q12_DESC', 'Está chegando a hora de erguer uma fenda. O mundo de'.SERVER_NAME.'é perigoso.<br><br>Muitos jogadores vivem roubando o dinheiro de outros jogadores. recursos. Construa um esconderijo para esconder alguns de seus recursos dos inimigos.');
define('Q12_ORDER', 'Ordem:</p>Construa uma fenda.');
define('Q12_RESP', 'Muito bem, agora é muito mais difícil para os seus colegas jogadores saquearem a sua aldeia.<br><br>Se estiverem sob ataque, os seus aldeões esconderão os recursos no Cranny por conta própria.');

define('Q13', 'Tarefa 13: Para Dois.');
define('Q13_DESC', 'In '.SERVER_NAME.'sempre há algo para fazer! Estenda um lenhador, um poço de barro, uma mina de ferro e uma área cultivada até o nível 2 cada.');
define('Q13_ORDER', 'Ordem:</p>Estenda um bloco de cada recurso até o nível 2.');
define('Q13_RESP', 'Muito bem, sua aldeia cresce e prospera!');

define('Q14', 'Tarefa 14: Instruções');
define('Q14_DESC', 'Nas instruções do jogo você pode encontrar pequenos textos informativos sobre diferentes edifícios e tipos de unidades.<br><br>Clique em &#39;instruções&#39; à esquerda para saber quanta madeira é necessária para o quartel.');
define('Q14_ORDER', 'Pedido:</p>Insira quanto custa o quartel de madeira');
define('Q14_BUTN', 'tarefa completa');
define('Q14_RESP', 'Exatamente! O quartel custa 210 madeiras.');

define('Q15', 'Tarefa 15: Edifício Principal');
define('Q15_DESC', 'Seus mestres construtores precisam de um edifício principal de nível 3 para erguer edifícios importantes, como o mercado ou o quartel.');
define('Q15_ORDER', 'Ordem:</p>Estenda seu edifício principal até o nível 3.');
define('Q15_RESP', 'Bom trabalho. O edifício principal de nível 3 foi concluído.<br><br>Com esta atualização, seus mestres construtores não apenas construirão mais tipos de edifícios, mas também o farão mais rapidamente.');

define('Q16', 'Tarefa 16: Avançado!');
define('Q16_DESC', 'Procure novamente sua classificação nas estatísticas do jogador e aproveite seu progresso.');
define('Q16_ORDER', 'Ordem:</p>Procure sua classificação nas estatísticas e insira-a aqui.');
define('Q16_RESP', 'Bom trabalho! Essa é a sua classificação atual.');

define('Q17', 'Tarefa 17: Armas ou Massa');
define('Q17_DESC', 'Agora você precisa tomar uma decisão: negociar pacificamente ou se tornar um guerreiro temido.<br><br>Para o mercado você precisa de um celeiro, para o quartel você precisa de um ponto de encontro.');
define('Q17_BUTN', 'Economia');
define('Q17_BUTN1', 'Militares');

define('Q18', 'Tarefa 18: Militar');
define('Q18_DESC', 'Uma decisão corajosa. Para poder enviar tropas você precisa de um ponto de encontro.<br><br>O ponto de encontro deve ser construído em um local de construção específico. O');
define('Q18_DESC1', 'canteiro de obras.');
define('Q18_DESC2', 'está localizado no lado direito do edifício principal, um pouco abaixo dele. O canteiro de obras em si é curvo.');
define('Q18_ORDER', 'Ordem:</p>Construa um ponto de encontro.');
define('Q18_RESP', 'Seu ponto de encontro foi erguido! Um bom passo em direção à dominação mundial!');

define('Q19', 'Tarefa 19: Quartel');
define('Q19_DESC', 'Agora você tem um edifício principal de nível 3 e um ponto de encontro. Isso significa que todos os pré-requisitos para a construção de quartéis foram cumpridos.<br><br>Você pode usar o quartel para treinar tropas para o combate.');
define('Q19_ORDER', 'Ordem:</p>Construa quartéis.');
define('Q19_RESP', 'Muito bem... Os melhores instrutores de todo o país se reuniram para treinar as habilidades de luta de seus homens até a melhor forma.');

define('Q20', 'Tarefa 20: Treine.');
define('Q20_DESC', 'Agora que você tem quartel você pode começar a treinar tropas. Treine dois');
define('Q20_ORDER', 'Por favor treine 2');
define('Q20_RESP', 'A base para o seu glorioso exército foi lançada.<br><br>Antes de enviar seu exército para saquear, você deve verificar com o.');
define('Q20_RESP1', 'Simulador de Combate');
define('Q20_RESP2', 'para ver quantas tropas você precisa para combater com sucesso um rato sem perdas.');

define('Q21', 'Tarefa 18: Economia');
define('Q21_DESC', 'Comércio e Economia foi sua escolha. Tempos dourados esperam por você com certeza!');
define('Q21_ORDER', 'Ordem:</p>Construa um Celeiro.');
define('Q21_RESP', 'Bom trabalho! Com o Celeiro você pode armazenar mais trigo.');

define('Q22', 'Tarefa 19: Armazém');
define('Q22_DESC', 'Não só o Crop precisa ser salvo. Outros recursos também podem ser desperdiçados se não forem armazenados corretamente. Construa um armazém!');
define('Q22_ORDER', 'Pedido:</p>Construir Armazém.');
define('Q22_RESP', ';Muito bem, seu Armazém está completo...&rdquo;</i><br>Agora você cumpriu todos os pré-requisitos necessários para construir um Mercado.');

define('Q23', 'Tarefa 20: Mercado.');
define('Q23_DESC', ';Construa um Mercado para poder negociar com outros jogadores.');
define('Q23_ORDER', 'Pedido:</p>Por favor, crie um Marketplace.');
define('Q23_RESP', ';O Marketplace foi concluído. Agora você pode fazer suas próprias ofertas e aceitar ofertas estrangeiras! Ao criar suas próprias ofertas, você deve pensar em oferecer o que os outros jogadores mais precisam para obter mais lucro.');

define('Q24', 'Tarefa 21: Tudo para 2.');
define('Q24_DESC', 'Agora devemos aumentar um pouco a produção de recursos. Construa um lenhador adicional, um poço de argila, uma mina de ferro e uma área agrícola adicional até o nível 1.');
define('Q24_ORDER', 'Ordem:</p>Estenda todos os blocos de recursos para o nível 2.');
define('Q24_RESP', 'Parabéns! Sua aldeia cresce e prospera...');

define('Q28', 'Tarefa 22: Aliança.');
define('Q28_DESC', 'O trabalho em equipe é importante no Travian. Os jogadores que trabalham juntos organizam-se em alianças. Receba um convite de uma aliança em sua região e junte-se a esta aliança. Alternativamente, você pode fundar sua própria aliança. Para fazer isso, você precisa de uma embaixada de nível 3.');
define('Q28_ORDER', 'Ordem:</p>Junte-se a uma aliança ou crie uma por conta própria.');
define('Q28_RESP', 'É bom! Agora você está em um sindicato chamado');
define('Q28_RESP1', ', e você é membro da aliança deles, mais rápido você progredirá...');

define('Q29', 'Tarefa 23: Edifício Principal até o Nível 5');
define('Q29_DESC', 'Para poder construir um palácio ou residência, você precisará de um edifício principal no nível 5.');
define('Q29_ORDER', 'Ordem:</p>Atualize seu edifício principal para o nível 5.');
define('Q29_RESP', 'O edifício principal está no nível 5 agora e você pode construir um palácio ou residência...');

define('Q30', 'Tarefa 24: Celeiro para o Nível 3.');
define('Q30_DESC', 'Para não perder colheita, você deve atualizar seu celeiro.');
define('Q30_ORDER', 'Pedido:</p>Atualize seu celeiro para o nível 3.');
define('Q30_RESP', 'Granary está no nível 3 agora...');

define('Q31', 'Tarefa 25: Armazém para o Nível 7');
define('Q31_DESC', 'Para garantir que seus recursos não transbordarão, você deve atualizar seu armazém.');
define('Q31_ORDER', 'Pedido:</p>Atualize seu armazém para o nível 7.');
define('Q31_RESP', 'O armazém foi atualizado para o nível 7...');

define('Q32', 'Tarefa 26: Tudo até cinco!');
define('Q32_DESC', 'Você sempre precisará de mais recursos. Os blocos de recursos são bastante caros, mas sempre terão retorno no longo prazo.');
define('Q32_ORDER', 'Ordem:</p>Atualize todos os blocos de recursos para o nível 5.');
define('Q32_RESP', 'Todos os recursos estão no nível 5, muito bom, sua vila cresce e prospera!');

define('Q33', 'Tarefa 27: Palácio ou Residência?');
define('Q33_DESC', 'Para fundar uma nova aldeia, você precisará de colonos. Aqueles que você pode treinar em um palácio ou em uma residência.');
define('Q33_ORDER', 'Ordem:</p>Construa um palácio ou residência até o nível 10.');
define('Q33_RESP', 'atingiu o nível 10, agora você pode treinar colonos e fundar sua segunda aldeia. Observe os pontos culturais...');

define('Q34', 'Tarefa 28: 3 colonos.');
define('Q34_DESC', 'Para fundar uma nova aldeia, você precisará de colonos. Eles podem ser treinados em um palácio ou em uma residência.');
define('Q34_ORDER', 'Ordem:</p>Treine 3 colonos.');
define('Q34_RESP', '3 colonos foram treinados. Para fundar uma nova vila você precisa de pelo menos');
define('Q34_RESP1', 'pontos de cultura...');

define('Q35', 'Tarefa 29: Nova Aldeia.');
define('Q35_DESC', 'Existem muitos blocos vazios no mapa. Encontre um que combine com você e encontre uma nova vila');
define('Q35_ORDER', 'Ordem:</p>Encontrei uma nova aldeia.');
define('Q35_RESP', 'Estou orgulhoso de você! Agora você tem duas aldeias e todas as possibilidades para construir um poderoso império. Desejo-lhe sorte com isso.');

define('Q36', 'Tarefa 30: Construa um');
define('Q36_DESC', 'Agora que você treinou alguns soldados, você deve construir um');
define('Q36_DESC1', 'também. Aumenta a defesa base e seus soldados receberão um bônus defensivo.');
define('Q36_ORDER', 'Pedido:</p>Construa um');
define('Q36_RESP', 'É disso que estou falando. UM');
define('Q36_RESP1', 'Muito útil. Aumenta a defesa das tropas na aldeia.');

define('Q37', 'Tarefas');
define('Q37_DESC', 'Todas as tarefas alcançadas!');

define('RESOURCES_OVERVIEW', 'Visão geral dos recursos');
define('YOUR_RES_DELIVERIES', 'Suas entregas de recursos');
define('DELIVERY', 'Entrega');
define('DELIVERY_TIME', 'Prazo de entrega');
define('STATUS', 'Status');
define('FETCH', 'buscar');
define('FETCHED', 'buscado');
define('ON_HOLD', 'em espera');
define('ONE_DAY_OF_TRAVIAN', '1 dia de Travian');
define('TWO_DAYS_OF_TRAVIAN', '2 dias Travian');

//Quest 25
define('Q25_7', 'Tarefa 7: Vizinhos!');
define('Q25_7_DESC', 'Ao seu redor, existem muitas aldeias diferentes. Um deles é nomeado.');
define('Q25_7_DESC1', 'Clique em &#39;Mapa&#39; no menu principal e procure aquela aldeia. O nome dos seus vizinhos aldeias podem ser vistas quando você passa o mouse sobre qualquer uma delas.');
define('Q25_7_ORDER', '</p><b>Ordem:</b><br>Procure as coordenadas de');
define('Q25_7_ORDER1', 'e insira-os aqui.');
define('Q25_7_RESP', 'Exatamente, aí');
define('Q25_7_RESP1', 'Aldeia! Tantos recursos quanto você chegar a esta aldeia. Bem, quase tanto...');

define('Q25_8', 'Tarefa 8: Enorme Exército!');
define('Q25_8_DESC', 'Agora tenho uma missão muito especial para você. Estou com fome. Dê-me 200 colheitas!<br><br>Em troca, tentarei organizar um enorme exército para proteger sua aldeia.');
define('Q25_8_ORDER', 'Ordem:</p>Envie 200 colheitas para o capataz.');
define('Q25_8_BUTN', 'Enviar colheita');
define('Q25_8_NOCROP', 'Não há colheita suficiente!');

define('Q25_9', 'Tarefa 9: Um de cada!');
define('Q25_9_DESC', 'In '.SERVER_NAME.'sempre há algo para fazer! Enquanto você espera por seu novo exército,<br><br>aumente um lenhador, um poço de argila, uma mina de ferro e uma área agrícola adicionais até o nível 1');
define('Q25_9_ORDER', 'Ordem:</p>Estenda mais um bloco de cada recurso até o nível 1.');
define('Q25_9_RESP', 'Muito bom, ótimo desenvolvimento da produção de recursos.');

define('Q25_10', 'Tarefa 10: Em breve!');
define('Q25_10_DESC', 'Agora há tempo para uma pequena pausa até que o exército gigantesco que lhe enviei chegue.<br><br>Até então você pode explorar o mapa ou estender alguns blocos de recursos.');
define('Q25_10_ORDER', 'Ordem:</p>Espere a chegada do exército do capataz');
define('Q25_10_RESP', 'Agora, um enorme exército do capataz chegou para proteger sua aldeia');
define('Q25_10_REWARD', 'Sua recompensa:</p>mais 2 dias de Travian');

define('Q25_11', 'Tarefa 11: Relatórios');
define('Q25_11_DESC', 'Cada vez que algo importante acontecer com sua conta, você receberá um relatório.<br><br>Você pode ver isso clicando na metade esquerda do quinto botão (da esquerda para a direita). Leia o relatório e volte aqui.');
define('Q25_11_ORDER', 'Pedido:</p>Leia seu relatório mais recente.');
define('Q25_11_RESP', 'Você recebeu? Muito bom. Aqui está sua recompensa.');

define('Q25_12', 'Tarefa 12: Tudo para 1.');
define('Q25_12_DESC', 'Agora devemos aumentar um pouco a produção de recursos.');
define('Q25_12_ORDER', 'Ordem:</p>Estenda todos os blocos de recursos para o nível 1.');
define('Q25_12_RESP', 'Muito bem, sua produção de recursos simplesmente prospera.<br><br>Em breve poderemos começar a construir edifícios na vila.');

define('Q25_13', 'Tarefa 13: Pomba da Paz');
define('Q25_13_DESC', 'Nos primeiros dias após a inscrição você estará protegido contra ataques de outros jogadores. Você pode ver quanto tempo dura essa proteção adicionando o código <b>[#0]</b> ao seu perfil.');
define('Q25_13_ORDER', 'Ordem:</p>Escreva o código <b>[#0]</b> em seu perfil adicionando-o a um dos dois campos de descrição.');
define('Q25_13_RESP', 'Bom trabalho! Agora todos podem ver que grande guerreiro aproxima o mundo.');

define('Q25_14', 'Tarefa 14: Cranny');
define('Q25_14_DESC', 'Está chegando a hora de erguer uma fenda. O mundo de <b>'.SERVER_NAME.'</b> é perigoso.<br><br>Muitos jogadores vivem roubando o dinheiro de outros jogadores. recursos. Construa um esconderijo para esconder alguns de seus recursos dos inimigos.');
define('Q25_14_ORDER', 'Ordem:</p>Construa uma fenda.');
define('Q25_14_RESP', 'Muito bem, agora é muito mais difícil para os seus colegas jogadores saquearem a sua aldeia.<br><br>Se estiverem sob ataque, os seus aldeões esconderão os recursos no Cranny por conta própria.');

define('Q25_15', 'Tarefa 15: Para Dois.');
define('Q25_15_DESC', 'In <b>'.SERVER_NAME.'</b> sempre há algo para fazer! Estenda um lenhador, um poço de barro, uma mina de ferro e uma área cultivada até o nível 2 cada.');
define('Q25_15_ORDER', 'Ordem:</p>Estenda um bloco de cada recurso até o nível 2.');
define('Q25_15_RESP', 'Muito bem, sua aldeia cresce e prospera!');

define('Q25_16', 'Tarefa 16: Instruções');
define('Q25_16_DESC', 'Nas instruções do jogo você pode encontrar pequenos textos informativos sobre diferentes edifícios e tipos de unidades.<br><br>Clique em &#39;instruções&#39; à esquerda para saber quanta madeira é necessária para o quartel.');
define('Q25_16_ORDER', 'Pedido:</p>Insira quanto custa o quartel de madeira');
define('Q25_16_BUTN', 'tarefa completa');
define('Q25_16_RESP', 'Exatamente! O quartel custa 210 madeiras.');

define('Q25_17', 'Tarefa 17: Edifício Principal');
define('Q25_17_DESC', 'Seus mestres construtores precisam de um edifício principal de nível 3 para erguer edifícios importantes, como o mercado ou o quartel.');
define('Q25_17_ORDER', 'Ordem:</p>Estenda seu edifício principal até o nível 3.');
define('Q25_17_RESP', 'Bom trabalho. O edifício principal nível 3 foi concluído.<br><br>Com esta atualização, seus mestres construtores podem construir mais tipos de edifícios e também mais rápido.');

define('Q25_18', 'Tarefa 18: Avançado!');
define('Q25_18_DESC', 'Procure novamente sua classificação nas estatísticas do jogador e aproveite seu progresso.');
define('Q25_18_ORDER', 'Ordem:</p>Procure sua classificação nas estatísticas e insira-a aqui.');
define('Q25_18_RESP', 'Bom trabalho! Essa é a sua classificação atual.');

define('Q25_19', 'Tarefa 19: Armas ou Massa');
define('Q25_19_DESC', 'Agora você precisa tomar uma decisão: negociar pacificamente ou se tornar um guerreiro temido.<br><br>Para o mercado você precisa de um celeiro, para o quartel você precisa de um ponto de encontro.');
define('Q25_19_BUTN', 'Economia');
define('Q25_19_BUTN1', 'Militares');

define('Q25_20', 'Tarefa 19: Economia');
define('Q25_20_DESC', 'Comércio e Economia foi sua escolha. Tempos dourados esperam por você com certeza!');
define('Q25_20_ORDER', 'Ordem:</p>Construa um Celeiro.');
define('Q25_20_RESP', 'Bom trabalho! Com o Celeiro você pode armazenar mais trigo.');

define('Q25_21', 'Tarefa 20: Armazém');
define('Q25_21_DESC', 'Não só o Crop precisa ser salvo. Outros recursos também podem ser desperdiçados se não forem armazenados corretamente. Construa um armazém!');
define('Q25_21_ORDER', 'Pedido:</p>Construir Armazém.');
define('Q25_21_RESP', ';Muito bem, seu Armazém está completo...&rdquo;</i><br>Agora você cumpriu todos os pré-requisitos necessários para construir um Mercado.');

define('Q25_22', 'Tarefa 21: Mercado.');
define('Q25_22_DESC', ';Construa um Mercado para poder negociar com outros jogadores.');
define('Q25_22_ORDER', 'Pedido:</p>Por favor, crie um Marketplace.');
define('Q25_22_RESP', 'O Marketplace foi concluído. Agora você pode fazer suas próprias ofertas e aceitar ofertas estrangeiras! Ao criar suas próprias ofertas, você deve pensar em oferecer o que os outros jogadores mais precisam para obter mais lucro.');

define('Q25_23', 'Tarefa 19: Militar');
define('Q25_23_DESC', 'Uma decisão corajosa. Para poder enviar tropas você precisa de um ponto de encontro.<br><br>O ponto de encontro deve ser construído em um local de construção específico. O');
define('Q25_23_DESC1', 'canteiro de obras.');
define('Q25_23_DESC2', 'está localizado no lado direito do edifício principal, um pouco abaixo dele. O canteiro de obras em si é curvo.');
define('Q25_23_ORDER', 'Ordem:</p>Construa um ponto de encontro.');
define('Q25_23_RESP', 'Seu ponto de encontro foi erguido! Um bom passo em direção à dominação mundial!');

define('Q25_24', 'Tarefa 20: Quartel');
define('Q25_24_DESC', 'Agora você tem um edifício principal de nível 3 e um ponto de encontro. Isso significa que todos os pré-requisitos para a construção de quartéis foram cumpridos.<br><br>Você pode usar o quartel para treinar tropas para o combate.');
define('Q25_24_ORDER', 'Ordem:</p>Construa quartéis.');
define('Q25_24_RESP', 'Muito bem... Os melhores instrutores de todo o país se reuniram para treinar as habilidades de luta de seus homens até a melhor forma.');

define('Q25_25', 'Tarefa 21: Treine.');
define('Q25_25_DESC', 'Agora que você tem quartel você pode começar a treinar tropas. Treine dois');
define('Q25_25_ORDER', 'Por favor treine 2');
define('Q25_25_RESP', 'A base para o seu glorioso exército foi lançada.<br><br>Antes de enviar seu exército para saquear, você deve verificar com o');
define('Q25_25_RESP1', 'Simulador de Combate');
define('Q25_25_RESP2', 'para ver quantas tropas você precisa para combater com sucesso um rato sem perdas.');

define('Q25_26', 'Tarefa 22: Tudo para 2.');
define('Q25_26_DESC', 'Agora é hora de ampliar novamente os pilares do poder e da riqueza! Dessa vez o nível 1 não chega... vai demorar um pouco mas no final valerá a pena. Estenda todos os seus blocos de recursos para o nível 2!');
define('Q25_26_ORDER', 'Ordem:</p>Estenda todos os blocos de recursos para o nível 2.');
define('Q25_26_RESP', 'Parabéns! Sua aldeia cresce e prospera...');

define('Q25_27', 'Tarefa 23: Amigos.');
define('Q25_27_DESC', 'Como jogador único, é difícil competir com os atacantes. É vantajoso se seus vizinhos gostarem de você.<br><br>É ainda melhor se você jogar com amigos. Você sabia que você pode ganhar'.GOLD_IMG.'convidando amigos?');
define('Q25_27_ORDER', 'Pedido:</p>Quanto'.GOLD_IMG.'você ganha por convidar um amigo?');
define('Q25_27_RESP', 'Correto! Você ganha 50'.GOLD_IMG.'se o seu amigo convidado tiver 2 aldeias.');

define('Q25_28', 'Tarefa 24: Construir Embaixada.');
define('Q25_28_DESC', 'O mundo do Travian é perigoso. Você já construiu um esconderijo para protegê-lo contra invasores.<br><br>Uma boa aliança lhe dará proteção ainda melhor.');
define('Q25_28_ORDER', 'Ordem:</p>Para aceitar convites de alianças, construa uma embaixada.');
define('Q25_28_RESP', 'Sim! Você pode esperar o convite de uma aliança ou criar a sua própria se a embaixada tiver nível 3');

define('Q25_29', 'Tarefa 25: Aliança.');
define('Q25_29_DESC', 'O trabalho em equipe é importante no Travian. Os jogadores que trabalham juntos organizam-se em alianças. Receba um convite de uma aliança em sua região e junte-se a esta aliança. Alternativamente, você pode fundar sua própria aliança. Para fazer isso, você precisa de uma embaixada de nível 3.');
define('Q25_29_ORDER', 'Ordem:</p>Junte-se a uma aliança ou crie sua própria aliança.');
define('Q25_29_RESP', 'Bom trabalho! Agora você está em um sindicato chamado');
define('Q25_29_RESP1', ', e você é membro da aliança deles.<br>Trabalhando juntos, todos vocês progredirão mais rápido...');

define('Q25_30', 'Tarefas');
define('Q25_30_DESC', 'Todas as tarefas alcançadas!');


//======================================================//
//================ UNITS - DO NOT EDIT! ================//
//======================================================//
define('U0', 'Herói');

//ROMAN UNITS
define('U1', 'Legionário');
define('U2', 'Pretoriano');
define('U3', 'Imperial');
define('U4', 'Equites Legati');
define('U5', 'Equites Imperatoris');
define('U6', 'Equites Cesaris');
define('U7', 'Aríete');
define('U8', 'Catapulta de Fogo');
define('U9', 'Senador');
define('U10', 'Colono');

//TEUTON UNITS
define('U11', 'Swinger de clube');
define('U12', 'Lanceiro');
define('U13', 'Homem do Machado');
define('U14', 'Escoteiro');
define('U15', 'Paladino');
define('U16', 'Cavaleiro Teutônico');
define('U17', 'Bater');
define('U18', 'Catapulta');
define('U19', 'Chefe');
define('U20', 'Colono');

//GAUL UNITS
define('U21', 'Falange');
define('U22', 'Espadachim');
define('U23', 'Desbravador');
define('U24', 'Teutates Trovão');
define('U25', 'Druidrista');
define('U26', 'Haeduan');
define('U27', 'Bater');
define('U28', 'Trabuco');
define('U29', 'Chefe');
define('U30', 'Colono');
define('U99', 'Armadilha');

//NATURE UNITS
define('U31', 'Rato');
define('U32', 'Aranha');
define('U33', 'Cobra');
define('U34', 'Bastão');
define('U35', 'Javali');
define('U36', 'Lobo');
define('U37', 'Urso');
define('U38', 'Crocodilo');
define('U39', 'Tigre');
define('U40', 'Elefante');

//NATARS UNITS
define('U41', 'Piqueiro');
define('U42', 'Guerreiro Espinhoso');
define('U43', 'Guarda');
define('U44', 'Aves de Rapina');
define('U45', 'Axerider');
define('U46', 'Cavaleiro Natariano');
define('U47', 'Elefante de Guerra');
define('U48', 'Balista');
define('U49', 'Imperador Natário');
define('U50', 'Colono Natariano');

//MONSTER UNITS
define('U51', 'Peão Monstro');
define('U52', 'Caçador de Monstros');
define('U53', 'Monstro Guerreiro');
define('U54', 'Fantasma');
define('U55', 'Corcel Monstro');
define('U56', 'Corcel de Guerra Monstruoso');
define('U57', 'Carneiro Monstro');
define('U58', 'Catapulta Monstruosa');
define('U59', 'Chefe Monstro');
define('U60', 'Colonizador Monstro');

//INDEX.php
define('LOGIN', 'Conecte-se');
define('PLAYERS', 'Jogadores');
define('MODERATOR', 'Moderador');
define('ACTIVE', 'Ativo');
define('ONLINE', 'On-line');
define('TUTORIAL', 'Tutorial');
if(!defined('FAQ')) define('FAQ', 'Perguntas frequentes');
if(!defined('SPIELREGELN')) define('SPIELREGELN', 'Regras do jogo');
define('PLAYER_STATISTICS', 'Estatísticas do jogador');
define('TOTAL_PLAYERS', PLAYERS.'no total');
define('ACTIVE_PLAYERS', 'Jogadores ativos');
define('ONLINE_PLAYERS', PLAYERS.'on-line');
define('MP_STRATEGY_GAME', SERVER_NAME.'- o jogo de estratégia multijogador');
define('WHAT_IS', SERVER_NAME.'é um dos jogos de navegador mais populares do mundo. Como jogador em'.SERVER_NAME.', você construirá seu próprio império, recrutará um exército poderoso e lutará com seus aliados pela hegemonia no mundo do jogo.');
define('REGISTER_FOR_FREE', 'Cadastre-se aqui gratuitamente!');
define('LATEST_GAME_WORLD', 'Último mundo do jogo');
define('LATEST_GAME_WORLD2', 'Registre-se no mundo dos<br>jogos mais recentes e aproveite<br>as vantagens de<br>ser um dos<br>primeiros jogadores.');
define('PLAY_NOW', 'Jogar'.SERVER_NAME.'agora');
define('LEARN_MORE', 'Saiba mais <br>sobre'.SERVER_NAME.'!');
define('LEARN_MORE2', 'Agora com um sistema de servidor<br>revolucionado, gráficos<br>completamente novos <br>Este clone é o Shiz!');
define('COMUNITY', 'Comunidade');
define('BECOME_COMUNITY', 'Faça parte da nossa comunidade agora!');
define('BECOME_COMUNITY2', 'Faça parte de uma das<br>maiores comunidades<br>de jogos do<br>mundo.');
define('NEWS', 'Notícias');
define('SCREENSHOTS', 'Capturas de tela');
if(!defined('FAQ')) define('FAQ', 'FAQ');
if(!defined('SPIELREGELN')) define('SPIELREGELN', 'Regras');
define('AGB', 'Termos e Condições');
define('LEARN1', 'Atualize seus campos e minas para aumentar sua produção de recursos. Você precisará de recursos para construir edifícios e treinar soldados.');
define('LEARN2', 'Construa e expanda os edifícios da sua aldeia. Os edifícios melhoram a sua infra-estrutura geral, aumentam a sua produção de recursos e permitem-lhe pesquisar, treinar e actualizar as suas tropas.');
define('LEARN3', 'Visualize e interaja com o ambiente ao seu redor. Você pode fazer novos amigos ou novos inimigos, usar os oásis próximos e observar como seu império cresce e se fortalece.');
define('LEARN4', 'Acompanhe sua melhoria e sucesso e compare-se com outros jogadores. Veja a classificação dos 10 melhores e lute para ganhar uma medalha semanal.');
define('LEARN5', 'Receba relatórios detalhados sobre suas aventuras, negociações e batalhas. Não se esqueça de conferir os novos relatórios sobre os acontecimentos que acontecem ao seu redor.');
define('LEARN6', 'Troque informações e conduza diplomacia com outros jogadores. Lembre-se sempre de que a comunicação é a chave para conquistar novos amigos e resolver conflitos antigos.');
define('LOGIN_TO', 'Faça login em'.SERVER_NAME);
define('REGIN_TO', 'Registre-se em'.SERVER_NAME);
define('P_ONLINE', 'Jogadores on-line:');
define('P_TOTAL', 'Jogadores no total:');
define('CHOOSE', 'Por favor escolha um servidor.');
define('STARTED', 'O servidor começou'. round((time() - COMMENCE) / 86400) .' days ago.');

//ANMELDEN.php
define('NICKNAME', 'Apelido');
define('EMAIL', 'E-mail');
define('PASSWORD', 'Senha');
define('NW', 'Noroeste');
define('NE', 'Nordeste');
define('SW', 'Sudoeste');
define('SE', 'Sudeste');
define('RANDOM', 'aleatório');
define('ACCEPT_RULES', 'Aceito as regras do jogo e os termos e condições gerais.');
define('ONE_PER_SERVER', 'Cada jogador só pode possuir UMA conta por servidor.');
define('BEFORE_REGISTER', 'Antes de registrar uma conta você deve ler as <a href="/anleitung.php" target="_blank">instruções</a> do Travian ro1 para ver as vantagens e desvantagens específicas das três tribos.');
define('BUILDING_UPGRADING', 'Prédio:');
define('HOURS', 'horas');


//ATTACKS ETC.
define('TROOP_MOVEMENTS', 'Movimentos de tropas:');
define('ARRIVING_REINF_TROOPS', 'Chegando tropas de reforço');
define('ARRIVING_ATTACKING_TROOPS', 'Chegando tropas atacantes');
define('ARRIVING_REINF_TROOPS_SHORT', 'Reinf.');
define('OWN_ATTACKING_TROOPS', 'Próprias tropas de ataque');
define('ATTACK', 'Ataque');
define('OWN_REINFORCING_TROOPS', 'Próprias tropas de reforço');
define('NEWVILLAGE', 'Nova aldeia.');
define('FOUNDNEWVILLAGE', 'Fundando uma nova aldeia');
define('UNDERATTACK', 'A aldeia está sob ataque');
define('OASISATTACK', 'O Oasis está sob ataque');
define('OASISATTACKS', 'Oásis Att.');
define('RETURNFROM', 'Retorno de');
define('REINFORCEMENTFOR', 'Reforço para');
define('ATTACK_ON', 'Atacar para');
define('RAID_ON', 'Invadir para');
define('SCOUTING', 'Escotismo');
define('PRISONERS', 'Prisioneiros');
define('PRISONERSIN', 'Prisioneiros em');
define('PRISONERSFROM', 'Prisioneiros de');
define('TROOPS', 'Tropas');
define('BOUNTY', 'Recompensa');
define('ARRIVAL', 'Chegada');
define('CATAPULT_TARGET', 'Alvo(s) da catapulta');
define('INCOMING_TROOPS', 'Tropas que chegam');
define('TROOPS_ON_THEIR_WAY', 'Tropas a caminho');
define('OWN_TROOPS', 'Próprias tropas');
define('ON', 'on');
define('AT', 'at');
define('UPKEEP', 'Manutenção');
define('SEND_BACK', 'Enviar de volta');
define('TROOPS_IN_THE_VILLAGE', 'Tropas na aldeia');
define('TROOPS_IN_OTHER_VILLAGE', 'Tropas em outra aldeia');
define('TROOPS_IN_OASIS', 'Tropas em oásis');
define('KILL', 'Matar');
define('FROM', 'De');
define('SEND_TROOPS', 'Enviar tropas');
define('TASKMASTER', 'Capataz');
define('TO_THE_TASK', 'Para a tarefa');
define('VILLAGE_OF_THE_ELDERS', 'aldeia dos mais velhos');
define('VILLAGE_OF_THE_ELDERS_TROOPS', 'aldeia das tropas mais velhas');

//SEND TROOP
define('REINFORCE', 'Reforço');
define('NORMALATTACK', 'Ataque normal');
define('RAID', 'Ataque');
define('OR', 'or');
define('SENDTROOP', 'Enviar tropas');
define('NOTROOP', 'sem tropas');

//map
define('DETAIL', 'Detalhes');
define('ABANDVALLEY', 'Vale abandonado');
define('OCCUPIED', 'Ocupado');
define('UNOCCUPIED', 'Desocupado');
define('UNOCCUOASIS', 'Oásis desocupado');
define('OCCUOASIS', 'Oásis ocupado');
define('THERENOINFO', 'Não há<br>informações disponíveis.');
define('LANDDIST', 'Distribuição de terras');
define('TRIBE', 'Tribo');
define('ALLIANCE', 'Aliança');
define('POP', 'População');
define('REPORT', 'Relatório');
define('OPTION', 'Opções');
define('CENTREMAP', 'Mapa central');
define('FNEWVILLAGE', 'Encontrou uma nova aldeia');
define('CULTUREPOINT', 'pontos de cultura');
define('BUILDRALLY', 'construir um ponto de encontro');
define('SETTLERSAVAIL', 'colonos disponíveis');
define('BEGINPRO', 'proteção para iniciantes');
define('SENDMERC', 'Enviar comerciante(s)');
define('BAN', 'Jogador foi banido');
define('BUILDMARKET', 'Construir mercado');
define('PERHOUR', 'por hora');
define('BONUS', 'Bônus');
define('MAP', 'Mapa');
define('LARGE_MAP', 'Mapa grande');
define('LARGE_MAP_DESC', 'Mostrar o mapa grande em uma janela extra');
define('CROPFINDER', 'Localizador de corte');
define('NORTH', 'Norte');
define('EAST', 'Leste');
define('SOUTH', 'Sul');
define('WEST', 'Oeste');
define('CLOSE_MAP', 'Fechar mapa');
define('AND', 'e');

//other
define('VILLAGE', 'Aldeia');
define('STATISTICS', 'Estatísticas');
define('OASIS', 'Oásis');
define('NO_OASIS', 'Você não possui nenhum oásis.');
define('NO_VILLAGES', 'Não existem aldeias.');
define('PLAYER', 'Jogador');

//LOGIN.php
define('COOKIES', 'Você deve ter os cookies habilitados para poder fazer login. Se você compartilha este computador com outras pessoas, você deve sair após cada sessão para sua própria segurança.');
define('NAME', 'Nome');
define('PW_FORGOTTEN', 'Esqueceu a senha?');
define('PW_REQUEST', 'Depois você pode solicitar um novo que será enviado para o seu endereço de e-mail.');
define('PW_GENERATE', 'Gere uma nova senha.');
define('EMAIL_NOT_VERIFIED', 'E-mail não verificado!');
define('EMAIL_FOLLOW', 'Siga este link para ativar sua conta.');
define('VERIFY_EMAIL', 'Verifique o e-mail.');
define('SERVER_STARTS_IN', 'O servidor iniciará em:');
define('START_NOW', 'COMECE AGORA');


//404.php
define('NOTHING_HERE', 'Nada aqui!');
define('WE_LOOKED', 'Já procuramos 404 vezes, mas não encontramos nada');

//MASSMESSAGE.php
define('MASS', 'Conteúdo da mensagem');
define('MASS_SUBJECT', 'Assunto:');
define('MASS_COLOR', 'Cor da mensagem:');
define('MASS_REQUIRED', 'Todos os campos obrigatórios');
define('MASS_UNITS', 'Imagens (unidades):');
define('MASS_SHOWHIDE', 'Mostrar/Ocultar');
define('MASS_READ', 'Leia isto: depois de adicionar o smilie, você deve adicionar o número à esquerda ou à direita após o número, caso contrário a imagem não funcionará');
define('MASS_CONFIRM', 'Confirmação');
define('MASS_REALLY', 'Você realmente deseja enviar MassIGM?');
define('MASS_ABORT', 'Abortando agora');
define('MASS_SENT', 'IGM em massa foi enviado');

//BUILDINGS
define('WOODCUTTER', 'Lenhador');
define('WOODCUTTER_DESC', 'O lenhador derruba árvores para produzir madeira. Quanto mais você estende o lenhador, mais madeira é produzida.<br>Ao construir uma serraria, você pode aumentar ainda mais a produção');
define('CLAYPIT', 'Poço de barro');
define('CLAYPIT_DESC', 'Aqui se produz argila. Ao aumentar seu nível, você aumenta a produção de argila.<br>Ao construir uma olaria, você pode aumentar ainda mais a produção');
define('IRONMINE', 'Mina de Ferro');
define('IRONMINE_DESC', 'Aqui, os mineiros reúnem o precioso recurso do ferro. Ao aumentar o nível da mina, você aumenta sua produção de ferro.<br>Ao construir uma fundição de ferro, você pode aumentar ainda mais a produção');
define('CROPLAND', 'Terras agrícolas');
define('CROPLAND_DESC', 'A comida da sua população é produzida aqui. Ao aumentar o nível da área cultivada, você aumenta a produção agrícola.<br>Ao construir um moinho de grãos e uma padaria, você pode aumentar ainda mais a produção');

define('SAWMILL', 'Serraria');
define('SAWMILL_DESC', 'A madeira cortada pelos lenhadores é processada aqui. A Serraria impulsiona a produção de madeira na aldeia. No nível 1, aumenta a produção de madeira em 5%, e cada vez que você a atualiza, a produção aumenta em 5% a mais, para um total de 25% após 5 níveis.<br>O bônus da Serraria e de todos os edifícios que fornecem bônus de recursos se aplicam apenas à vila em que o edifício é construído.<br>Observe que o bônus da Serraria não se aplica a outros efeitos de bônus, como a renda do Oásis ou o bônus 10% PLUS.<br>Também existem aldeias que consistem em 3. ou 5 campos de madeira. Quanto mais campos houver em uma aldeia, mais eficientemente os níveis da Serraria poderão ser');
define('CURRENT_WOOD_BONUS', 'Bônus de madeira atual:');
define('WOOD_BONUS_LEVEL', 'Bônus de madeira no nível');
define('MAX_LEVEL', 'Construindo já no nível máximo');
define('PERCENT', 'Por cento');

define('BRICKYARD', 'Alvenaria');
define('CURRENT_CLAY_BONUS', 'Bônus de argila atual:');
define('CLAY_BONUS_LEVEL', 'Bônus de argila no nível');
define('BRICKYARD_DESC', 'Clay se converte em tijolos aqui. The Brickyard impulsiona a produção de argila na aldeia. No nível 1, aumenta a produção de argila em 5%, e cada vez que você o atualiza, a produção aumenta em 5% a mais, para um total de 25% após 5 níveis.<br>O bônus da Brickyard e de todos os edifícios que fornecem bônus de recursos se aplicam apenas à vila em que o edifício é construído.<br>Observe que o bônus da Brickyard não se aplica a outros efeitos de bônus, como a renda do Oásis ou o bônus 10% PLUS.<br>Também existem aldeias que consistem em 3. ou 5 campos de argila. Quanto mais campos em uma vila, mais os níveis da Brickyard podem ser eficientes');

define('IRONFOUNDRY', 'Fundição de Ferro');
define('CURRENT_IRON_BONUS', 'Bônus de ferro atual:');
define('IRON_BONUS_LEVEL', 'Bônus de ferro no nível');
define('IRONFOUNDRY_DESC', 'O ferro derrete aqui. A Fundição de Ferro aumenta a produção de ferro na aldeia. No nível 1, aumenta a produção de ferro em 5%, e cada vez que você o atualiza, a produção aumenta em 5% a mais, para um total de 25% após 5 níveis.<br>O bônus da Fundição de Ferro e todos os edifícios que fornecem bônus de recursos aplicam-se apenas à vila em que o edifício é construído.<br>Observe que o bônus da Fundição de Ferro não se aplica a outros efeitos de bônus, como a renda do Oásis ou o bônus PLUS de 10%.<br>Também existem aldeias que consistem em 3 ou 5 campos de ferro. Quanto mais campos houver em uma vila, mais eficientemente os níveis da Fundição de Ferro poderão ser aumentados.');

define('GRAINMILL', 'Moinho de grãos');
define('CURRENT_CROP_BONUS', 'Bônus de colheita atual:');
define('CROP_BONUS_LEVEL', 'Bônus de colheita no nível');
define('GRAINMILL_DESC', 'O grão se transforma em farinha aqui. O Moinho de Grãos impulsiona a produção de alimentos na aldeia. No nível 1, aumenta a produção de alimentos em 5%, e cada vez que você o atualiza, a produção aumenta em 5% a mais, para um total de 25% após 5 níveis.<br>Use em conjunto com a Padaria para um aumento geral na produção agrícola de até 50%.<br>O bônus do Moinho de Grãos e de todos os edifícios que fornecem bônus de recursos se aplicam apenas à vila em que o edifício foi construído.<br>Observe que o bônus do Moinho de Grãos não se aplica a outros efeitos de bônus, como Renda do oásis ou bônus de 10% PLUS.<br>Também existem aldeias que consistem em 9 ou 15 campos de cultivo. Quanto mais campos houver em uma aldeia, mais os níveis do Moinho de Grãos poderão ser eficientemente');

define('BAKERY', 'Padaria');
define('BAKERY_DESC', 'O pão é assado com farinha aqui. A Padaria impulsiona a produção de alimentos na aldeia. No nível 1, aumenta a produção de alimentos em 5%, e cada vez que você o atualiza, a produção aumenta em 5% a mais, para um total de 25% após 5 níveis.<br>Quando usado em conjunto com o Moinho de Grãos, pode aumentar a produção agrícola em até 50%.<br>O bônus da Padaria e de todos os edifícios que fornecem bônus de recursos se aplicam apenas à vila em que o edifício foi construído.<br>Observe que o bônus da Padaria não se aplica a outros efeitos de bônus, como Oásis. renda ou o bônus de 10% MAIS.<br>Existem também aldeias compostas por 9 ou 15 campos de cultivo. Quanto mais campos numa aldeia, mais os níveis da Padaria podem ser eficientemente');

define('WAREHOUSE', 'Armazém');
define('CURRENT_CAPACITY', 'Capacidade atual:');
define('CAPACITY_LEVEL', 'Capacidade em nível');
define('RESOURCE_UNITS', 'Unidades de recursos');
define('WAREHOUSE_DESC', 'Os recursos madeira, argila e ferro ficam armazenados no armazém. Ao aumentar o seu nível, você aumenta a capacidade do seu armazém. Pode ser construído várias vezes, uma vez construído no nível máximo');

define('GRANARY', 'Celeiro');
define('CROP_UNITS', 'Unidades de cultivo');
define('GRANARY_DESC', 'A colheita produzida nas suas quintas é armazenada no celeiro. Ao aumentar o seu nível, você aumenta a capacidade do celeiro. Pode ser construído várias vezes, uma vez construído no nível máximo');

define('BLACKSMITH', 'Ferreiro');
define('ACTION', 'Ação');
define('UPGRADE', 'Atualizar');
define('UPGRADE_IN_PROGRESS', 'Atualização em<br>progresso');
define('UPGRADE_BLACKSMITH', 'Atualizar<br>ferreiro');
define('UPGRADES_COMMENCE_BLACKSMITH', 'As atualizações podem começar quando o ferreiro for concluído.');
define('MAXIMUM_LEVEL', 'Nível<br>máximo');
define('EXPAND_WAREHOUSE', 'Expandir<br>armazém');
define('EXPAND_GRANARY', 'Expandir<br>celeiro');
define('ENOUGH_RESOURCES', 'Recursos suficientes');
define('CROP_NEGATIVE ', 'A produção agrícola é negativa, então você nunca alcançará os recursos necessários');
define('TOO_FEW_RESOURCES', 'Poucos<br>recursos');
define('UPGRADING', 'Atualizando');
define('DURATION', 'Duração');
define('COMPLETE', 'Completo');
define('BLACKSMITH_DESC', 'As armas dos seus guerreiros são aprimoradas nos fornos de fusão do ferreiro. Ao aumentar seu nível, você pode ordenar a fabricação de armas ainda melhores');

define('ARMOURY', 'Arsenal');
define('UPGRADE_ARMOURY', 'Atualizar<br>Arsenal');
define('UPGRADES_COMMENCE_ARMOURY', 'As atualizações podem começar quando o arsenal estiver concluído.');
define('ARMOURY_DESC', 'A armadura dos seus guerreiros é aprimorada nos fornos de fusão do arsenal. Ao aumentar seu nível, você pode encomendar a fabricação de armaduras ainda melhores');

define('TOURNAMENTSQUARE', 'Praça do Torneio');
define('CURRENT_SPEED', 'Bônus de velocidade atual:');
define('SPEED_LEVEL', 'Bônus de velocidade no nível');
define('TOURNAMENTSQUARE_DESC', 'Suas tropas podem aumentar sua resistência na Praça do Torneio. Quanto mais o edifício for atualizado, mais rápido suas tropas ultrapassarão uma distância mínima de'.TS_THRESHOLD.'quadrados');

define('MAINBUILDING', 'Edifício Principal');
define('CURRENT_CONSTRUCTION_TIME', 'Tempo de construção atual:');
define('CONSTRUCTION_TIME_LEVEL', 'Tempo de construção no nível');
define('DEMOLITION_BUILDING', 'Demolição do edifício:</h2><p>Se já não necessita de um edifício, pode ordenar a demolição do edifício.</p>');
define('DEMOLISH', 'Demolir');
define('DEMOLITION_OF', 'Demolição de');
define('MAINBUILDING_DESC', 'Os mestres construtores da aldeia vivem no edifício principal. Quanto maior o nível, mais rápido seus mestres construtores concluem a construção de novos edifícios.');

define('RALLYPOINT', 'Ponto de encontro');
define('RALLYPOINT_COMMENCE', 'O movimento das tropas será exibido quando o'.RALLYPOINT.'está concluído');
define('OVERVIEW', 'Visão geral');
define('REINFORCEMENT', 'Reforço');
define('EVASION_SETTINGS', 'configurações de evasão');
define('SEND_TROOPS_AWAY_MAX', 'Mande as tropas embora no máximo');
define('TIMES', 'vezes');
define('PER_EVASION', 'por evasão');
define('RALLYPOINT_DESC', 'As tropas da sua aldeia se reúnem aqui. A partir daqui, você pode enviá-los para conquistar, atacar ou reforçar outras aldeias.<br>Se houver menos unidades de ataque do que o nível do ponto de encontro, você poderá ver o tipo de unidade que está atacando.');
define('COMBAT_SIMULATOR', 'Simulador de Combate');

define('MARKETPLACE', 'Mercado');
define('MERCHANT', 'Comerciantes');
define('OR_', 'or');
define('GO', 'go');
define('UNITS_OF_RESOURCE', 'unidades de recurso');
define('MERCHANT_CARRY', 'Cada comerciante pode transportar');
define('MERCHANT_COMING', 'Comerciantes chegando');
define('TRANSPORT_FROM', 'Transporte de');
define('ARRIVAL_IN', 'Chegada em');
define('NO_COORDINATES_SELECTED', 'Nenhuma coordenada selecionada');
define('CANNOT_SEND_RESOURCES', 'Você não pode enviar recursos para a mesma aldeia');
define('BANNED_CANNOT_SEND_RESOURCES', 'O jogador foi banido. Você não pode enviar recursos para ele');
define('RESOURCES_NO_SELECTED', 'Recursos não selecionados');
define('ENTER_COORDINATES', 'Insira as coordenadas ou o nome da aldeia');
define('TOO_FEW_MERCHANTS', 'Poucos comerciantes');
define('OWN_MERCHANTS_ONWAY', 'Próprios comerciantes a caminho');
define('MERCHANTS_RETURNING', 'Comerciantes retornando');
define('TRANSPORT_TO', 'Transporte para');
define('I_AN_SEARCHING', 'Estou pesquisando');
define('I_AN_OFFERING', 'estou oferecendo');
define('OFFERS_MARKETPLACE', 'Ofertas no mercado');
define('NO_AVAILABLE_OFFERS', 'Nenhuma oferta no mercado');
define('OFFERED_TO_ME', 'Oferecido<br>para mim');
define('WANTED_TO_ME', 'Procurado<br>de mim');
define('NOT_ENOUGH_MERCHANTS', 'Comerciante insuficiente');
define('ACCEP_OFFER', 'Aceitar oferta');
define('NO_AVALIBLE_OFFERS', 'Não há ofertas disponíveis no mercado');
define('SEARCHING', 'Procurando');
define('OFFERING', 'Oferta');
define('MAX_TIME_TRANSPORT', 'máx. tempo de transporte');
define('OWN_ALLIANCE_ONLY', 'apenas aliança própria');
define('INVALID_OFFER', 'Oferta inválida');
define('INVALID_MERCHANTS_REPETITION', 'Taxa de repetição de comerciantes inválidos');
define('USER_ON_VACATION', 'O jogador está em modo férias');
define('VACATION_MODE', 'Modo férias');
define('VACATION_DESC', 'Se você planeja ficar ausente por um longo período de tempo e não deseja contratar uma babá, você pode configurar sua conta para o Modo Férias. Durante esse período, sua conta irá parar de produzir recursos, CP, pesquisas, tropas, etc., e irá parar de receber ataques, reforços, ataques, essencialmente congelando sua conta. Lembre-se, isto apenas congela o seu Travian, não o tempo. Se você for membro do Gold Club, o prazo expirará durante esse período e se você tiver selecionado a renovação automática, o recurso de renovação automática será cancelado durante o modo de férias. Observe que você deve definir no mínimo 2 dias no modo de vacinação e NÃO MAIS DE 14 dias');
define('VACATION_DESC2', 'Use o modo de férias para proteger suas aldeias durante sua ausência.<br>Durante as férias ficarão inativas as próximas ações:');
define('VAC_OP1', 'Envie ou receba tropas');
define('VAC_OP2', 'Iniciar novo pedido de construção');
define('VAC_OP3', 'Usar mercado');
define('VAC_OP4', 'Treine novas tropas');
define('VAC_OP5', 'Junte-se a uma aliança');
define('VAC_OP6', 'Excluir conta');
define('VAC_COND1', 'Nenhuma tropa em movimento');
define('VAC_COND2', 'Nenhuma tropa a caminho de outras aldeias');
define('VAC_COND3', 'Nenhuma tropa é enviada para reforços em outras aldeias');
define('VAC_COND4', 'Nenhum jogador tem reforços em suas aldeias');
define('VAC_COND5', 'Não tenho o Mundo Maravilha');
define('VAC_COND6', 'Não possui nenhum artefato');
define('VAC_COND7', 'Você não está mais na proteção do jogador');
define('VAC_COND8', 'Não tenha tropas em suas armadilhas');
define('VAC_COND9', 'Sua conta não está em processo de exclusão');
define('NOT_ENOUGH_RESOURCES', 'Recursos insuficientes');
define('OFFER', 'Oferecer');
define('SEARCH', 'Procurar');
define('OWN_OFFERS', 'Ofertas próprias');
define('ALL', 'Todos');
define('NPC_TRADE', 'Comércio NPC');
define('SUM', 'Soma');
define('REST', 'Descansar');
define('TRADE_RESOURCES', 'Negocie recursos em (etapa 2 de 2');
define('DISTRIBUTE_RESOURCES', 'Distribuir recursos em (etapa 1 de 2)');
define('OF', 'of');
define('NPC_COMPLETED', 'NPC concluído');
define('BACK_BUILDING', 'De volta ao prédio');
define('YOU_CAN_NAT_NPC_WW', 'Você não pode usar o comércio de NPCs na vila da WW.');
define('NPC_TRADING', 'Negociação de NPCs');
define('SEND_RESOURCES', 'Enviar recursos');
define('BUY', 'Comprar');
define('TRADE_ROUTES', 'Rotas comerciais');
define('DESCRIPTION', 'Descrição');
define('G_DESCR', 'Descrição geral');
define('TIME_LEFT', 'Tempo restante');
define('START', 'Começar');
define('NO_TRADE_ROUTES', 'Nenhuma rota comercial ativa');
define('TRADE_ROUTE_TO', 'Rota comercial para');
define('CHECKED', 'verificado');
define('DAYS', 'dias');
define('EXTEND', 'Estender');
define('EDIT', 'Editar');
define('EXTEND_TRADE_ROUTES', 'Estender a rota comercial em <b>7</b> dias para');
define('CREATE_TRADE_ROUTES', 'Criar nova rota comercial');
define('DELIVERIES', 'Entregas');
define('START_TIME_TRADE', 'Hora de início');
define('CREATE_TRADE_ROUTE', 'Criar rota comercial');
define('TARGET_VILLAGE', 'Aldeia alvo');
define('EDIT_TRADE_ROUTES', 'Editar rota comercial');
define('TRADE_ROUTES_DESC', 'A rota comercial permite que você defina rotas para o seu comerciante que ele percorrerá todos os dias em um determinado horário. <br><br> O padrão é válido por <b>7</b> dias, mas você pode estendê-lo por <b>7</b> dias pelo custo de');
define('NPC_TRADE_DESC', 'Com o comerciante NPC você pode distribuir os recursos em seu armazém como desejar. <br><br> A primeira linha mostra o estoque atual. Na segunda linha você pode escolher outra distribuição. A terceira linha mostra a diferença entre o estoque antigo e o novo.');
define('MARKETPLACE_DESC', 'No mercado, você pode negociar recursos com outros jogadores. Quanto maior o seu nível, mais recursos podem ser transportados pelos seus comerciantes ao mesmo tempo');

define('EMBASSY', 'Embaixada');
define('TAG', 'Marcação');
define('TO_THE_ALLIANCE', 'para a aliança');
define('JOIN_ALLIANCE', 'juntar-se à aliança');
define('REFUSE', 'recusar');
define('ACCEPT', 'aceitar');
define('NO_INVITATIONS', 'Não há convites disponíveis.');
define('NO_CREATE_ALLIANCE', 'O jogador banido não pode criar uma aliança.');
define('FOUND_ALLIANCE', 'aliança encontrada');
define('EMBASSY_DESC', 'A embaixada é um lugar para diplomatas. No nível 1 você pode ingressar em uma aliança, e depois de estendê-la para o nível 3 você mesmo pode fundar uma.<br>O número máximo de membros em uma aliança é 60');

define('BARRACKS', 'Quartel');
define('QUANTITY', 'Quantidade');
define('MAX', 'Máx.');
define('TRAINING', 'Treinamento');
define('FINISHED', 'Finalizado');
define('UNIT_FINISHED', 'A próxima unidade será concluída em');
define('AVAILABLE', 'Disponível');
define('TRAINING_COMMENCE_BARRACKS', 'O treinamento pode começar quando o quartel estiver concluído.');
define('BARRACKS_DESC', 'A infantaria pode ser treinada no quartel. Quanto maior o seu nível, mais rápido as tropas são treinadas');

define('STABLE', 'Estável');
define('AVAILABLE_ACADEMY', 'Nenhuma unidade disponível. Pesquisa na academia');
define('TRAINING_COMMENCE_STABLE', 'O treinamento pode começar quando o estábulo for concluído.');
define('STABLE_DESC', 'A cavalaria pode ser treinada no estábulo. Quanto maior o seu nível, mais rápido as tropas são treinadas');

define('WORKSHOP', 'Oficina');
define('TRAINING_COMMENCE_WORKSHOP', 'O treinamento pode começar quando o workshop for concluído.');
define('WORKSHOP_DESC', 'Máquinas de cerco, como catapultas e aríetes, podem ser construídas na oficina. Quanto maior o seu nível, mais rápido essas unidades são produzidas');

define('ACADEMY', 'Academia');
define('RESEARCH_AVAILABLE', 'Não há pesquisas disponíveis');
define('RESEARCH_COMMENCE_ACADEMY', 'A pesquisa pode começar quando a academia estiver concluída.');
define('RESEARCH', 'Pesquisar');
define('EXPAND_WAREHOUSE1', 'Expandir armazém');
define('EXPAND_GRANARY1', 'Expandir celeiro');
define('RESEARCH_IN_PROGRESS', 'Pesquisa em<br>progresso');
define('RESEARCHING', 'Pesquisando');
define('PREREQUISITES', 'Pré-requisitos');
define('SHOW_MORE', 'mostrar mais');
define('HIDE_MORE', 'esconder mais');
define('ACADEMY_DESC', 'Novos tipos de unidades podem ser pesquisados ​​na academia. Ao aumentar seu nível, você pode ordenar a pesquisa de unidades melhores');

define('CRANNY', 'Cranny');
define('CURRENT_HIDDEN_UNITS', 'Unidades atualmente ocultas por recurso:');
define('HIDDEN_UNITS_LEVEL', 'Unidades ocultas por recurso em nível');
define('UNITS', 'unidades');
define('CRANNY_DESC', 'O esconderijo oculta parte dos seus recursos caso a aldeia seja atacada. Estes recursos não podem ser roubados.<br>No nível 1, o esconderijo pode proteger '.(100*((int)CRANNY_CAPACITY)).' de cada recurso. A capacidade dos esconderijos gauleses é 1,5 vezes maior.<br>Se um herói teutônico atacar uma aldeia, os esconderijos podem proteger apenas 80% de sua capacidade normal.');

define('TOWNHALL', 'Prefeitura');
define('CELEBRATIONS_COMMENCE_TOWNHALL', 'As celebrações podem começar quando a prefeitura estiver concluída.');
define('GREAT_CELEBRATIONS', 'Grande celebração');
define('CULTURE_POINTS', 'Pontos de cultura');
define('HOLD', 'segurar');
define('CELEBRATIONS_IN_PROGRESS', 'Comemoração<br>em andamento');
define('CELEBRATIONS', 'Celebrações');
define('TOWNHALL_DESC', 'Na prefeitura você pode realizar celebrações pomposas. Tal celebração aumenta seus pontos de cultura.<br>Os pontos de cultura são necessários para fundar ou conquistar novas aldeias. Cada edifício produz pontos de cultura e quanto maior o seu nível, mais pontos de cultura produz');

define('RESIDENCE', 'Residência');
define('CAPITAL', 'Esta é a sua capital');
define('RESIDENCE_TRAIN_DESC', 'Para fundar uma nova aldeia você precisa de uma residência de nível 10 ou 20 e 3 colonos. Para conquistar uma nova aldeia você precisa de uma residência de nível 10 ou 20 e de um senador, chefe ou cacique.');
define('PRODUCTION_POINTS', 'Produção desta aldeia:');
define('PRODUCTION_ALL_POINTS', 'Produção de todas as aldeias:');
define('POINTS_DAY', 'Pontos de cultura por dia');
define('VILLAGES_PRODUCED', 'Suas aldeias produziram');
define('POINTS_NEED', 'pontos no total. Para fundar ou conquistar uma nova aldeia você precisa');
define('POINTS', 'pontos');
define('INHABITANTS', 'Habitantes');
define('COORDINATES', 'Coordenadas');
define('EXPANSION', 'Expansão');
define('TRAIN', 'Trem');
define('DATE', 'Data');
define('CONQUERED_BY_VILLAGE', 'Aldeias fundadas ou conquistadas por esta aldeia');
define('NONE_CONQUERED_BY_VILLAGE', 'Nenhuma outra aldeia foi fundada ou conquistada por esta aldeia ainda.');
define('RESIDENCE_CULTURE_DESC', 'Para expandir o seu império você precisa de pontos de cultura. Esses pontos de cultura aumentam com o passar do tempo e mais rápido à medida que os níveis de construção aumentam.');
define('RESIDENCE_LOYALTY_DESC', 'Ao atacar com senadores, chefes ou caciques, a lealdade de uma aldeia pode ser derrubada. Se chegar a zero, a aldeia passa a fazer parte do reino do atacante. A lealdade desta aldeia está atualmente em');
define('RESIDENCE_DESC', 'A Residência protege a vila contra conquistas inimigas. Você pode construir uma residência por aldeia. Unidades que podem fundar uma nova aldeia ou conquistar aldeias existentes podem ser treinadas aqui.<br>Além disso, a residência oferece um espaço de expansão nos níveis 10 e 20 cada.');

define('PALACE', 'Palácio');
define('PALACE_CONSTRUCTION', 'Palácio em construção');
define('PALACE_TRAIN_DESC', 'Para fundar uma nova aldeia você precisa de um palácio de nível 10, 15 ou 20 e 3 colonos. Para conquistar uma nova aldeia você precisa de um palácio de nível 10, 15 ou 20 e um senador, chefe ou cacique.');
define('CHANGE_CAPITAL', 'mudar capital');
define('SECURITY_CHANGE_CAPITAL', 'Tem certeza de que deseja alterar seu capital?<br><b>Não é possível desfazer isso!</b><br>Por segurança, você deve inserir sua senha para confirmar:<br>');
define('PALACE_DESC', 'O edifício do palácio é único. Você só pode construir uma em todo o seu reino e pode proclamar essa vila como sua capital. Também protege a aldeia contra conquistas inimigas. Unidades que podem fundar uma nova aldeia ou conquistar aldeias existentes podem ser treinadas aqui.<br>Além disso, o palácio oferece um slot de expansão nos níveis 10, 15 e 20 cada.');

define('TREASURY', 'Tesouraria');
define('TREASURY_COMMENCE', 'Os artefatos podem ser visualizados quando a tesouraria estiver concluída.');
define('ARTEFACTS_AREA', 'Artefatos em sua área');
define('NO_ARTEFACTS_AREA', 'Não há artefatos em sua área.');
define('OWN_ARTEFACTS', 'Artefatos próprios');
define('CONQUERED', 'Conquistado');
define('DISTANCE', 'Distância');
define('EFFECT', 'Efeito');
define('ACCOUNT', 'Conta');
define('SMALL_ARTEFACTS', 'Pequenos artefatos');
define('LARGE_ARTEFACTS', 'Grandes artefatos');
define('NO_ARTEFACTS', 'Não há artefatos.');
define('ANY_ARTEFACTS', 'Você não possui nenhum artefato.');
define('OWNER', 'Proprietário');
define('AREA_EFFECT', 'Área de efeito');
define('VILLAGE_EFFECT', 'Efeito aldeia');
define('ACCOUNT_EFFECT', 'Efeito da conta');
define('UNIQUE_EFFECT', 'Efeito único');
define('REQUIRED_LEVEL', 'Nível necessário');
define('TIME_CONQUER', 'Hora de conquistar');
define('TIME_ACTIVATION', 'Hora de ativação');
define('NEXT_EFFECT', 'Próximo efeito');
define('FORMER_OWNER', 'Antigo(s) proprietário(s)');
define('BUILDING_STRONGER', 'Construindo mais forte com');
define('BUILDING_WEAKER', 'Construindo mais fraco com');
define('TROOPS_FASTER', 'Torna as tropas mais rápidas com');
define('TROOPS_SLOWEST', 'Torna as tropas mais lentas com');
define('SPIES_INCREASE', 'Espiões aumentam a habilidade com');
define('SPIES_DECRESE', 'Espiões diminuem a habilidade com');
define('CONSUME_LESS', 'Todas as tropas consomem menos com');
define('CONSUME_HIGH', 'Todas as tropas consomem muito com');
define('TROOPS_MAKE_FASTER', 'As tropas ficam mais rápidas com');
define('TROOPS_MAKE_SLOWEST', 'As tropas são mais lentas com');
define('YOU_CONSTRUCT', 'Você pode construir');
define('CRANNY_INCREASED', 'A capacidade do Cranny é aumentada em');
define('CRANNY_DECRESE', 'A capacidade do Cranny é diminuída em');
define('WW_BUILDING_PLAN', 'Você pode construir a Maravilha do Mundo');
define('NO_WW', 'Não existem maravilhas do mundo');
define('NO_PREVIOUS_OWNERS', 'Não há proprietários anteriores.');
define('TREASURY_DESC', 'As riquezas do seu império são mantidas no tesouro. Um tesouro só pode armazenar um artefato por vez.<br>Você precisa de um tesouro de nível 10 para um artefato pequeno ou de nível 20 para um artefato grande');

define('TRADEOFFICE', 'Escritório Comercial');
define('CURRENT_MERCHANT', 'Carga comercial atual:');
define('MERCHANT_LEVEL', 'Carga do comerciante no nível');
define('TRADEOFFICE_DESC', 'No escritório comercial, os comerciantes\' as carroças são melhoradas e equipadas com cavalos mais poderosos. Quanto maior o seu nível, mais seus comerciantes serão capazes de transportar');

define('GREATBARRACKS', 'Grande Quartel');
define('TRAINING_COMMENCE_GREATBARRACKS', 'O treinamento pode começar quando o grande quartel estiver concluído.');
define('GREATBARRACKS_DESC', 'O Grande Quartel permite que você construa um segundo Quartel na mesma vila, mas as tropas custam 3 vezes o valor original.<br>Combinado com o Quartel normal, você pode treinar suas tropas duas vezes mais rápido em uma vila.');

define('GREATSTABLE', 'Grande Estábulo');
define('TRAINING_COMMENCE_GREATSTABLE', 'O treinamento pode começar quando o grande estábulo for concluído.');
define('GREATSTABLE_DESC', 'O Grande Estábulo permite que você construa um segundo Estábulo na mesma vila, mas as tropas custam 3 vezes o valor original.<br>Combinado com o Estábulo normal, você pode treinar suas tropas duas vezes mais rápido em uma vila.');

define('CITYWALL', 'Muralha da Cidade');
define('DEFENCE_NOW', 'Bônus de defesa agora:');
define('DEFENCE_LEVEL', 'Bônus de defesa em nível');
define('CITYWALL_DESC', 'Fornece um bônus de defesa para suas tropas (((1,03 ^ nível) * 100)% + 10) pontos defensivos por nível em relação ao valor defensivo básico de uma vila. A Muralha de nível mais alto dará às suas tropas um bônus de defesa maior.<br>Específico da tribo: somente romanos');

define('EARTHWALL', 'Parede da Terra');
define('EARTHWALL_DESC', 'Fornece um bônus de defesa para suas tropas (((1,02 ^ nível) * 100)% + 6) pontos de defesa por nível em relação ao valor defensivo básico de uma vila. Uma Muralha de Terra de nível mais alto dará às suas tropas um bônus de defesa maior.<br>Específico da tribo: somente Teutões');

define('PALISADE', 'Paliçada');
define('PALISADE_DESC', 'Fornece um bônus de defesa para suas tropas (((1,025 ^ nível) * 100)% + 8) pontos defensivos por nível em relação ao valor defensivo básico de uma vila. Uma paliçada de nível mais alto dará às suas tropas um bônus de defesa maior.<br>Específico da tribo: somente gauleses');

define('STONEMASON', 'Loja do Pedreiro');
define('CURRENT_STABILITY', 'Bônus de estabilidade atual:');
define('STABILITY_LEVEL', 'Bônus de estabilidade no nível');
define('STONEMASON_DESC', 'O Pedreiro é um especialista em lapidação de pedra. Quanto mais alto for o nível da Loja do Pedreiro, maior será a estabilidade dos edifícios da sua aldeia. Para cada nível, este edifício aumentará a durabilidade em 10%, para um máximo de 200%de durabilidade para seus edifícios.<br>Este edifício só pode ser construído em uma conta Capital.');

define('BREWERY', 'Cervejaria');
define('CURRENT_BONUS', 'Bônus atual:');
define('BONUS_LEVEL', 'Bônus em nível');
define('BREWERY_DESC', 'Hidromel saboroso é produzido aqui. As bebidas tornam seus soldados mais corajosos e fortes ao atacar outros (1% por nível da Cervejaria). Infelizmente, o poder de persuasão dos líderes é reduzido em 50% e as catapultas só podem fazer ataques aleatórios. Só pode ser construído na capital, mas afeta todas as suas aldeias. Os festivais de hidromel sempre duram 72 horas.<br>Específico da tribo: somente teutões');

define('TRAPPER', 'Caçador');
define('CURRENT_TRAPS', 'Armadilhas máximas atuais para treinar:');
define('TRAPS_LEVEL', 'Máximo de armadilhas para treinar em nível');
define('TRAPS', 'Armadilhas');
define('TRAP', 'Armadilha');
define('CURRENT_HAVE', 'Você atualmente tem');
define('WHICH_OCCUPIED', 'dos quais estão ocupados.');
define('TRAINING_COMMENCE_TRAPPER', 'O treinamento pode começar quando o caçador estiver concluído.');
define('TRAPPER_DESC', 'O caçador protege sua aldeia com armadilhas bem escondidas. Isso significa que inimigos incautos podem ser aprisionados e não poderão mais prejudicar sua aldeia.<br>As tropas não podem ser libertadas com um ataque. Se o dono das armadilhas libertar os cativos, todas as armadilhas serão reparadas automaticamente.<br>Específico da tribo: somente gauleses');

define('HEROSMANSION', 'Mansão do Herói');
define('HERO_READY', 'O herói estará pronto em');
define('NAME_CHANGED', 'O nome do herói foi alterado');
define('NOT_UNITS', 'Unidades não disponíveis');
define('NOT', 'Não');
define('TRAIN_HERO', 'Treine novo herói');
define('REVIVE', 'Reviver');
define('OASES', 'Oásis');
define('DELETE', 'Excluir');
define('RESOURCES', 'Recursos');
define('OFFENCE', 'Ofensa');
define('DEFENCE', 'Defesa');
define('OFF_BONUS', 'Fora do bônus');
define('DEF_BONUS', 'Bônus Def');
define('REGENERATION', 'Regeneração');
define('DAY', 'Dia');
define('EXPERIENCE', 'Experiência');
define('YOU_CAN', 'Você pode');
define('RESET', 'reiniciar');
define('YOUR_POINT_UNTIL', 'seus pontos até que você esteja nivelado');
define('OR_LOWER', 'ou inferior!');
define('YOUR_HERO_HAS', 'Seu herói tem');
define('OF_HIT_POINTS', 'de seus pontos de vida');
define('ERROR_NAME_SHORT', 'Erro: nome muito curto');
define('HEROSMANSION_DESC', 'A mansão do herói é o lar do seu glorioso herói.<br>Nos níveis de construção 10, 15 e 20, você pode usar seu herói para anexar um oásis desocupado à sua aldeia, um para cada um desses níveis, respectivamente. Dependendo do oásis, você obterá um aumento de produção para um determinado tipo de recurso (ou até dois recursos, de alguns oásis)');

define('GREATWAREHOUSE', 'Grande Armazém');
define('GREATWAREHOUSE_DESC', 'O grande armazém tem 3 vezes a capacidade de um armazém normal.<br>Este edifício só pode ser construído nas aldeias das maravilhas do mundo ou com um artefacto Natariano especial');

define('GREATGRANARY', 'Grande Celeiro');
define('GREATGRANARY_DESC', 'O grande celeiro tem 3 vezes a capacidade de um celeiro normal.<br>Este edifício só pode ser construído nas aldeias das maravilhas do mundo ou com um artefacto Natariano especial');

define('WONDER', 'Maravilha do mundo');
define('WORLD_WONDER', 'Maravilha do Mundo');
define('WONDER_DESC', 'Uma Maravilha do Mundo (também conhecida como WW) é tão surpreendente quanto parece. Cada nível custa muitos recursos. É quase impossível para um único jogador construir uma WW sozinho. A razão é que você não só precisa de muitos recursos, mas também de tropas para proteger seu precioso edifício.<br>Para construir a WW você precisa de um Plano de Construção Antigo. Você pode conseguir isso atacando uma vila Natar com seu herói. Você precisa ter um tesouro de nível 10 vazio e seu herói deve sobreviver. Com esse plano e um nível extremamente alto de recursos, você pode iniciar a maravilha do mundo.<br>Quando chegar ao nível 50, você precisará de outra pessoa em sua aliança para ter um segundo plano de construção ativo. Você não pode fazer tudo sozinho.<br>Terminando um nível 100 da Guerra Mundial, você ganhará o servidor Travian e será o fim do mundo do jogo.<br>Quando terminar, aparecerá uma mensagem informando quem ganhou e as estatísticas. Você não pode mais construir, mas pode enviar mensagens às pessoas até que o servidor seja reiniciado');
define('WORLD_WONDER_CHANGE_NAME', 'Você precisa ter o nível 1 da Maravilha do Mundo para poder mudar seu nome');
define('WORLD_WONDER_NAME', 'Nome da Maravilha do Mundo');
define('WORLD_WONDER_NOTCHANGE_NAME', 'Você não pode alterar o nome da Maravilha do Mundo após o nível 10');
define('WORLD_WONDER_NAME_CHANGED', 'Nome alterado');

define('HORSEDRINKING', 'Bebedouro para cavalos');
define('HORSEDRINKING_DESC', 'Diminui o tempo de treinamento e a manutenção da cavalaria. Também pode ser construído nas aldeias da Maravilha Romana do Mundo.<br>Acelera o tempo de treinamento das unidades de cavalaria em 1% por nível e reduz o consumo de colheita de algumas unidades dependendo do seu nível.<br>Específico da tribo: somente romanos');

define('GREATWORKSHOP', 'Ótima Oficina');
define('TRAINING_COMMENCE_GREATWORKSHOP', 'O treinamento pode começar quando o ótimo workshop for concluído.');
define('GREATWORKSHOP_DESC', 'A Grande Oficina permite que você construa uma segunda Oficina na mesma vila, mas catapultas e aríetes custam 3 vezes o valor original.<br>Combinado com a Oficina normal, você pode treinar suas tropas duas vezes mais rápido em uma vila');

define('BUILDING_MAX_LEVEL_UNDER', 'Edifício nível máximo em construção');
define('BUILDING_BEING_DEMOLISHED', 'Prédio atualmente em demolição');
define('COSTS_UPGRADING_LEVEL', 'Custos</b> para atualizar para o nível');
define('WORKERS_ALREADY_WORK', 'Os trabalhadores já estão trabalhando.');
define('CONSTRUCTING_MASTER_BUILDER', 'Construindo com mestre construtor');
define('COSTS', 'Custos');
define('WORKERS_ALREADY_WORK_WAITING', 'Os trabalhadores já estão trabalhando. (loop de espera)');
define('ENOUGH_FOOD_EXPAND_CROPLAND', 'Não há comida suficiente. Expandir as terras agrícolas.');
define('UPGRADE_WAREHOUSE', 'Atualizar armazém');
define('UPGRADE_GRANARY', 'Atualizar Celeiro');
define('YOUR_CROP_NEGATIVE', 'A sua produção agrícola é negativa, você nunca obterá os recursos necessários.');
define('UPGRADE_LEVEL', 'Atualizar para nível');
define('WAITING', '(loop de espera)');
define('NEED_WWCONSTRUCTION_PLAN', 'Precisa de plano de construção da WW');
define('NEED_MORE_WWCONSTRUCTION_PLAN', 'Precisa de mais plano de construção da WW');
define('CONSTRUCT_NEW_BUILDING', 'Construir novo edifício');
define('SHOWSOON_AVAILABLE_BUILDINGS', 'mostrar em breve prédios disponíveis');
define('HIDESOON_AVAILABLE_BUILDINGS', 'ocultar edifícios disponíveis em breve');

// gold plus
define('GOLD_SHOP', 'Loja de Ouro');
define('PACKAGE_A', 'Pacote A');
define('PACKAGE_B', 'Pacote B');
define('PACKAGE_C', 'Pacote C');
define('PACKAGE_D', 'Pacote D');
define('PACKAGE_E', 'Pacote E');
define('PAYMENT_METHOD', 'Método de pagamento');
define('PACKAGES_NOT_REFUND', 'Nenhum dos pacotes é reembolsável');
define('PLUS_FUNC', 'Função mais');
define('REMAINING', 'Restante');
define('MINS', 'minutos');
define('ACTIVATE', 'Ativar');
define('TOO_LITTLE_GOLD', 'Muito pouco ouro');
define('GOLD_ON', 'On'); // "attack on" and "gold feature on" can be not the same in different languages
define('PLUS_END', 'Sua vantagem PLUS terminou');
define('NPC', 'NPC');
define('NO_GOLD', 'Atualmente você não possui ouro');
define('GOLD_CLUB', 'Clube Ouro');
define('NOW', 'agora');
define('NPC_TRADE_GOLD', 'Negocie com o comerciante NPC');
define('COMPLETE_CONSTRUCTION_R_GOLD', 'Conclua pedidos de construção e pesquisas nesta vila agora (não funciona para Palácio e Residência)');
define('FOR_GAME_SERVER', 'Rodada inteira do jogo');
define('HAVE_NO_INVITED', 'Você ainda não trouxe novos jogadores');
define('INVITE_FRIENDS_GOLD', 'Convide amigos e receba Ouro grátis');
define('NEED_MORE_GOLD', 'Você precisa de mais ouro');
define('ADD_PLUS_FAIL', 'Falha na tentativa mais');
define('ADD_BONUS_LUMBER_FAIL', 'Tentativa falhada de madeira');
define('ADD_BONUS_CLAY_FAIL', 'Tentativa fracassada de argila');
define('ADD_BONUS_IRON_FAIL', 'Tentativa de ferro falhada');
define('ADD_BONUS_CROP_FAIL', 'Tentativa de corte falhada');
define('SELECT_GOLD_OPTION', 'Selecione a opção que deseja ativar ou estender');
define('GET_NOW', 'Obtenha agora');
define('BUY_NOW', 'Comprar agora');
define('SELECT_REWARD', 'Selecione a recompensa');
define('VIP_ACCOUNT', 'Conta VIP');
define('USER_NOT_EXISTS', 'O nome da conta que você digitou não existe');
define('STATUS_UPDATED', 'Seu status foi atualizado');

// profile
define('PREFERENCES', 'Preferências');
define('VACATION', 'Férias');
define('ACTIVATE_VACATION', 'Deseja ativar o modo férias');
define('GRAPH_PACK', 'Pacote Gráfico');
define('PLAYER_PROFILE', 'Perfil do jogador');
define('CHANGE_PASSWORD', 'Alterar a senha');
define('OLD_PASSWORD', 'Senha Antiga');
define('NEW_PASSWORD', 'Nova Senha');
define('CHANGE_EMAIL', 'Alterar e-mail');
define('CHANGE_EMAIL2', 'Por favor, insira seu endereço de e-mail antigo e novo. Você receberá um trecho de código em ambos os endereços de e-mail que deverá inserir aqui');
define('OLD_EMAIL', 'E-mail antigo');
define('NEW_EMAIL', 'Novo e-mail');
define('ACCOUNT_SITTERS', 'Assistentes de conta');
define('ACCOUNT_SITTERS2', 'Uma babá pode fazer login em sua conta usando seu nome e sua senha. Você pode ter até dois assistentes');
define('SITTER_NAME', 'Nome da babá');
define('NO_SITTERS', 'Você não tem babás');
define('RM_SITTER', 'Remover babá');
define('YOU_ARE_SITTER', 'Você foi inscrito como babá nas seguintes contas. Você pode cancelar isso clicando no X vermelho');
define('DELETE_ACCOUNT', 'Excluir conta');
define('DELETE_ACCOUNT2', 'Você pode excluir sua conta aqui. Após iniciar o cancelamento, levará três dias para concluir o cancelamento da sua conta. Você pode cancelar este processo nas primeiras 24 horas');
define('YES', 'Sim');
define('NO', 'No');
define('CONFIRM_W_PASS', 'Confirme com senha');
define('MEDALS', 'Medalhas');
define('PLAYER_HAS', 'Este jogador tem'); // bird 1
define('HOURS_OF_BG_PROT', 'horas restantes de proteção para iniciantes'); // bird 1
define('PLAYER_WAS_REG_ON', 'Este jogador registrou sua conta em'); // bird 2
define('NATARS_ACC', 'Conta oficial do Natar'); // natars
define('WW_V_M', 'Aldeia Oficial das Maravilhas do Mundo'); // WW Village
define('ROMAN_T_M', 'Os Romanos: Devido ao seu elevado nível de desenvolvimento social e tecnológico, os Romanos são mestres na construção e na sua coordenação. Além disso, as suas tropas fazem parte da elite do Travian. Eles são muito equilibrados e úteis no ataque e na defesa'); // roman tribe medal
define('TEUTON_T_M', 'Os Teutões: Os Teutões são a tribo mais agressiva. Suas tropas são notórias e temidas por sua raiva e frenesi quando atacam. Eles se movem como uma horda saqueadora, sem medo da morte'); // teuton tribe medal
define('GAUL_T_M', 'Os Gauleses: Os Gauleses são os mais pacíficos de todas as três tribos do Travian. Suas tropas são treinadas para uma defesa excelente, mas sua capacidade de ataque ainda pode competir com as outras duas tribos. Os gauleses nascem cavaleiros e seus cavalos são famosos pela velocidade. Isso significa que seus cavaleiros podem atingir o inimigo exatamente onde podem causar mais danos e cuidar deles rapidamente.'); // gaul tribe medal
define('ADMIN_M', 'Administrador oficial do servidor');
define('MH_M', 'Servidor Oficial Global Multihunter');
define('MH_M2', 'O Multihunter é uma posição oficial do Travian usada principalmente para aplicação das regras do Travian dentro de um servidor. Todos os Multihunters usam a conta chamada Multihunter com sua única vila localizada em (0|0). Um Multihunter não pode jogar no servidor em que é Multihunter, mas ser um jogador ativo em outros servidores');
define('NATURE_M2', 'As tropas da natureza são os animais que vivem em oásis desocupados. Você pode usar o simulador de combate para ver se possui tropas suficientes para derrotar os animais em um oásis que deseja conquistar, mas lembre-se de que você só pode atacar oásis. Tenha em mente que todos os animais acima do Urso podem matar sua tropa travian contemporânea de nível máximo em combate individual');
define('TASKMASTER_M', 'Conta do capataz');
define('VETERAN_P', 'Jogador veterano');
define('VETERAN_3_M', 'Medalha conquistada por jogar 3 anos de Travian');
define('VETERAN_5_M', 'Medalha conquistada por jogar 5 anos de Travian');
define('VETERAN_10_M', 'Medalha conquistada por jogar 10 anos de Travian');
define('ATT_W_M', 'Atacantes da semana');
define('DEF_W_M', 'Defensores da Semana');
define('POP_W_M', 'Escaladores pop da semana');
define('ROB_W_M', 'Ladrões da semana');
define('CLIMB_W_M', 'Escaladores de classificação da semana');
define('ATT_DEF_10_W_M', 'Receber esta medalha mostra que você está entre os 10 melhores atacantes e defensores da semana');
define('ATT_3_W_M', 'Receber esta medalha mostra que você esteve entre os 3 melhores atacantes da semana');
define('DEF_3_W_M', 'Receber esta medalha mostra que você esteve entre os 3 melhores Defensores da semana');
define('POP_3_W_M', 'Receber esta medalha mostra que você esteve entre os 3 melhores Pop Climbers da semana');
define('ROB_3_W_M', 'Receber esta medalha mostra que você estava entre os 3 melhores ladrões da semana');
define('CLIMB_3_W_M', 'Receber esta medalha mostra que você esteve entre os 3 melhores escaladores da semana');
define('ATT_10_W_M', 'Receber esta medalha mostra que você esteve entre os 10 melhores atacantes da semana');
define('DEF_10_W_M', 'Receber esta medalha mostra que você esteve entre os 10 melhores Defensores da semana');
define('POP_10_W_M', 'Receber esta medalha mostra que você esteve entre os 10 melhores Pop Climbers da semana');
define('ROB_10_W_M', 'Receber esta medalha mostra que você esteve entre os 10 melhores ladrões da semana');
define('CLIMB_10_W_M', 'Receber esta medalha mostra que você esteve entre os 10 melhores escaladores da semana');
define('RECEIVED_IN_W', 'Recebido na semana');
define('POINTS_M', 'Pontos');
define('RANKS', 'Classificações');
define('WEEK', 'Semana');
define('CATEGORY', 'Categoria');
define('RANK', 'Classificação');
define('BB_CODE', 'Código BB');
define('IN_ROW', 'em uma fileira');
define('ADMIN1', 'Administrador');
define('MULTIH1', 'Multicaçador');
define('PLAYER_ADMIN', 'Este jogador é administrador');
define('PLAYER_MH', 'Este jogador é Multihunter');
define('PLAYER_BANNED', 'Este jogador está BANIDO');
define('PLAYER_VACATION', 'Este jogador está de FÉRIAS');
if(!defined('BANNED')) define('BANNED', 'Banido');
define('GENDER', 'Gênero');
define('GENDER0', 'n / D');
define('MALE0', 'm');
define('MALE', 'Macho');
define('FEMALE0', 'f');
define('FEMALE', 'Fêmea');
define('LOCATION', 'Localização');
define('DIRECT_LINKS', 'Links diretos');
define('NUMBER0', 'No');
define('LINK_NAME', 'Nome do link');
define('LINK_TARGET', 'Destino do link');
define('AUTO_COMPL', 'Preenchimento automático');
define('AUTO_COMPL2', 'Usado para ponto de encontro e mercado');
define('OWN_VILLAGES', 'próprias aldeias');
define('VILLAGES_NEAR', 'aldeias dos arredores');
define('VILLAGES_ALLI_PLAYERS', 'aldeias de jogadores da aliança');
define('REPORT_FILTER', 'Filtro de relatório');
define('NO_REPORTS_TO_OWN', 'Não há relatórios de transferências para as próprias aldeias');
define('NO_REPORTS_TO_OTH', 'Não há relatórios de transferências para aldeias estrangeiras');
define('NO_REPORTS_FROM_OTH', 'Não há relatórios para transferências de aldeias estrangeiras');
define('CHANGE_PROFILE', 'Alterar perfil');
define('WRITE_MESSAGE', 'Escrever mensagem');
define('REPORT_PLAYER', 'Denunciar jogador');
define('ARTEFACT1', 'Artefato');
define('WoW1', 'Uau');
define('VILLAGE_NAME', 'Nome da aldeia');
define('BDAY', 'Aniversário');
define('CONDITIONS', 'Condições');
define('TIME_PREF', 'Preferências de horário');
define('TIME_ZONES_DESC', 'Aqui você pode alterar a hora exibida no Travian para se adequar ao seu fuso horário');
define('TIME_ZONE_L1', 'Europa');
define('TIME_ZONE_L2', 'UK');
define('TIME_ZONE_L3', 'Peru');
define('TIME_ZONE_L4', 'Ásia/Calcutá');
define('TIME_ZONE_L5', 'Ásia/Banguecoque');
define('TIME_ZONE_L6', 'EUA/Nova York');
define('TIME_ZONE_L7', 'EUA/Chicago');
define('TIME_ZONE_L8', 'Nova Zelândia');
define('MONTH1', 'janeiro');
define('MONTH2', 'Fevereiro');
define('MONTH3', 'Março');
define('MONTH4', 'abril');
define('MONTH5', 'Poderia');
define('MONTH6', 'Junho');
define('MONTH7', 'Julho');
define('MONTH8', 'Agosto');
define('MONTH9', 'Setembro');
define('MONTH10', 'Outubro');
define('MONTH11', 'novembro');
define('MONTH12', 'dezembro');

//artefact
define('ARCHITECTS_DESC', 'Todos os edifícios na área de efeito são mais fortes. Isso significa que você precisará de mais catapultas para danificar edifícios protegidos pelos poderes deste artefato.');
define('ARCHITECTS_SMALL', 'O pequeno segredo dos arquitetos');
define('ARCHITECTS_SMALLVILLAGE', 'Cinzel de diamante');
define('ARCHITECTS_LARGE', 'O grande segredo dos arquitetos');
define('ARCHITECTS_LARGEVILLAGE', 'Martelo de Mármore Gigante');
define('ARCHITECTS_UNIQUE', 'O segredo único dos arquitetos');
define('ARCHITECTS_UNIQUEVILLAGE', 'Pergaminhos de Hemons');
define('HASTE_DESC', 'Todas as tropas na área de efeito se movem mais rapidamente.');
define('HASTE_SMALL', 'As leves botas de titã');
define('HASTE_SMALLVILLAGE', 'Ferradura Opala');
define('HASTE_LARGE', 'As grandes botas de titã');
define('HASTE_LARGEVILLAGE', 'Carruagem Dourada');
define('HASTE_UNIQUE', 'As botas de titã exclusivas');
define('HASTE_UNIQUEVILLAGE', 'Sandálias Fidípides');
define('EYESIGHT_DESC', 'Todos os espiões (Scouts, Pathfinders e Equites Legati) aumentam sua capacidade de espionagem. Além disso, com todas as versões deste artefato você pode ver o TIPO de tropas que chegam, mas não quantas são.');
define('EYESIGHT_SMALL', 'Os olhos leves da águia');
define('EYESIGHT_SMALLVILLAGE', 'Conto de um Rato');
define('EYESIGHT_LARGE', 'Os grandes olhos das águias');
define('EYESIGHT_LARGEVILLAGE', 'Carta dos Generais');
define('EYESIGHT_UNIQUE', 'Os olhos únicos da águia');
define('EYESIGHT_UNIQUEVILLAGE', 'Diário de Sun Tzu');
define('DIET_DESC', 'Todas as tropas na área de artefatos consomem menos trigo, possibilitando manter um exército maior.');
define('DIET_SMALL', 'Ligeiro controle da dieta');
define('DIET_SMALLVILLAGE', 'Bandeja de prata');
define('DIET_LARGE', 'Ótimo controle da dieta');
define('DIET_LARGEVILLAGE', 'Arco de Caça Sagrado');
define('DIET_UNIQUE', 'Controle de dieta exclusivo');
define('DIET_UNIQUEVILLAGE', 'Cálice do Rei Arthur');
define('ACADEMIC_DESC', 'As tropas são construídas com uma certa porcentagem mais rápido dentro do escopo do artefato.');
define('ACADEMIC_SMALL', 'O ligeiro talento dos treinadores');
define('ACADEMIC_SMALLVILLAGE', 'Juramento dos Soldados Escritos');
define('ACADEMIC_LARGE', 'O grande talento dos treinadores');
define('ACADEMIC_LARGEVILLAGE', 'Declaração de Guerra');
define('ACADEMIC_UNIQUE', 'O talento único dos treinadores');
define('ACADEMIC_UNIQUEVILLAGE', 'Memórias de Alexandre, o Grande');
define('STORAGE_DESC', 'Com este plano de construção você poderá construir o Grande Celeiro ou Grande Armazém na Aldeia com o artefato, ou a conta completa dependendo do artefato. Contanto que você possua esse artefato, você poderá construir e ampliar esses edifícios.');
define('STORAGE_SMALL', 'Pequeno plano mestre de armazenamento');
define('STORAGE_SMALLVILLAGE', 'Esboço de Construtores');
define('STORAGE_LARGE', 'Ótimo plano mestre de armazenamento');
define('STORAGE_LARGEVILLAGE', 'Tábua Babilônica');
define('CONFUSION_DESC', 'A capacidade do Cranny é aumentada em uma certa quantidade para cada tipo de artefato. As catapultas só podem disparar aleatoriamente em aldeias dentro deste poder de artefato. As exceções são a WW, que sempre pode ser alvo, e a câmara do tesouro, que sempre pode ser alvo, exceto com o artefato único. Ao mirar em um campo de recursos, apenas campos de recursos aleatórios podem ser atingidos; ao mirar em um edifício, apenas edifícios aleatórios podem ser atingidos.');
define('CONFUSION_SMALL', 'Rivais ligeira confusão');
define('CONFUSION_SMALLVILLAGE', 'Mapa das Cavernas Ocultas');
define('CONFUSION_LARGE', 'Rivais grande confusão');
define('CONFUSION_LARGEVILLAGE', 'Bolsa sem fundo');
define('CONFUSION_UNIQUE', 'Rivais confusão única');
define('CONFUSION_UNIQUEVILLAGE', 'Cavalo de Tróia');
define('FOOL_DESC', 'A cada 24 horas ele recebe um efeito aleatório, bônus ou penalidade (todos são possíveis com exceção de grandes armazéns, grandes celeiros e planos de construção da WW). Eles mudam de efeito E escopo a cada 24 horas. O artefato único sempre receberá bônus positivos.');
define('FOOL_SMALL', 'Artefato do tolo leve');
define('FOOL_SMALLVILLAGE', 'Pingente da Travessura');
define('FOOL_UNIQUE', 'Artefato do tolo único');
define('FOOL_UNIQUEVILLAGE', 'Manuscrito Proibido');
define('WWVILLAGE', 'Aldeia da Guerra Mundial');
define('ARTEFACT', '<h1><b>Artefatos de Natars</b></h1>

Rumores sussurrantes ecoam pelas aldeias, compartilhando lendas contadas apenas pelos melhores contadores de histórias. Refere-se a NATARS, o guerreiro mais temido do mundo TRAVIAN. Matá-los é o sonho de qualquer herói, o propósito de qualquer lutador. Ninguém sabe como os NATARS conseguiram tanto poder e como seus guerreiros foram tão cruéis. Determinados a descobrir a fonte do poder dos NATARS, os combatentes enviam um grupo de espiões de elite para espioná-los. Não passo muitas horas e volto com medo nos olhos e equilibrando teorias fantásticas: parece que o poder natural vem dos objetos misteriosos que chamam de artefatos que roubaram de nossos ancestrais. Tente roubar os artefatos dela e você poderá controlar seu poder.

<img src="/img/x.gif" class="ArtefactsAnnouncement">

Chegou a hora de reivindicar artefatos. Colabore com sua aliança e traga seus preocupados para conseguir esses objetos procurados. No entanto, os NATARS não desistirão sem guerra aos artefactos... nem aos seus inimigos. Se você conseguir recuperar artefatos e conseguir rejeitar os inimigos, poderá coletar as recompensas. Seus edifícios se tornarão incrivelmente fortes e poderosos, e as tropas serão muito mais rápidas e consumirão menos comida. Capture os artefatos, traga glória ao seu império e torne-se novas lendas para seus seguidores.

Para roubar um, as seguintes coisas devem acontecer:

1. Você deve atacar a vila (SEM Raid!)
2. GANHE o ataque
3. Destrua o tesouro
4. Um tesouro vazio de nível 10 para PEQUENOS ARTEFATOS e nível 20 para GRANDES ARTEFATOS deve estar na aldeia de onde veio o ataque
5. Tenha um herói no ataque

Caso contrário, o próximo ataque àquela aldeia, vencendo com um herói e um tesouro vazio, levará o artefato.

Para construir uma WW, você deve possuir um plano (você = o proprietário da vila WW) do nível 0 ao 50, do nível 51 ao 100 você precisa de um plano adicional em sua aliança! Dois planos na conta da aldeia WW não funcionariam!

Os planos de construção podem ser conquistados imediatamente quando aparecem no servidor.

Haverá uma contagem regressiva no jogo, mostrando a hora exata do lançamento, 5 dias antes do lançamento.');

//WW Village Release Message
define('WWVILLAGEMSG', '<h1><b>Aldeias Maravilhas do Mundo</b></h1>

Incontáveis ​​dias se passaram desde as primeiras batalhas nas muralhas das aldeias amaldiçoadas dos Temíveis Natars, muitos exércitos tanto dos livres quanto do império Natariano lutaram e morreram diante das muralhas das muitas fortalezas das quais os Natars governaram toda a criação. Agora, com a poeira baixada e uma relativa calma instalada, os exércitos começaram a contar suas perdas e a recolher seus mortos, o fedor do combate ainda pairando no ar noturno, um cheiro de matança inesquecível em sua extensão e brutalidade, mas que logo seria ofuscado por outros. Os maiores exércitos dos Livres e dos Temidos Natars estavam se preparando para mais um novo ataque às cobiçadas antigas fortalezas do Império Natariano.
Logo os batedores chegaram contando uma visão impressionante e um lembrete arrepiante: um terrível exército de tamanho insondável havia sido avistado no fim do mundo, a capital Natariana, uma força tão grande e imparável que a poeira de sua marcha sufocaria toda a luz, uma força tão brutal e implacável que destruiria toda a esperança. O povo livre sabia que tinha que correr agora, correr contra o tempo e contra as intermináveis ​​hordas do Império Natariano para criar uma Maravilha do Mundo para restaurar a paz no mundo e derrotar a ameaça Natariana.
Mas erguer uma Maravilha tão grande não seria uma tarefa fácil, seriam necessários planos de construção criados num passado distante, planos de uma natureza tão misteriosa que mesmo o mais sábio dos sábios não conhecia o seu conteúdo ou localização.
Dezenas de milhares de batedores vagaram por toda a existência procurando em vão por esses planos místicos, procurando em todos os lugares, exceto na temida Capital Natariana, mas não conseguiram encontrá-los. Hoje porém, eles voltam trazendo boas notícias, voltam revelando os locais dos planos, escondidos pelos exércitos dos Natars dentro de fortalezas secretas construídas para ficarem escondidas dos olhos do homem.
Agora começa a reta final, quando os maiores exércitos do povo Livre e dos Natars entrarão em confronto em todo o mundo pelo destino de tudo o que existe sob o céu. Esta é a guerra que ecoará através das eras, esta é a sua guerra, e aqui você gravará seu nome ao longo da história, aqui você se tornará uma lenda.

<img src="/img/x.gif" class="WWVillagesAnnouncement" title="'.WWVILLAGE.'" alt="'.WWVILLAGE.'">

Para conquistar um, as seguintes coisas devem acontecer:

1. Você deve atacar a vila (SEM Raid!)
2. GANHE o ataque
3. Destrua a RESIDÊNCIA
4. Você deve diminuir a lealdade para 0 com: SENADORES, CHEFE, CHEFE
5. Você deve ter pontos de cultura suficientes para conquistar a vila

Caso contrário, o próximo ataque àquela aldeia, vencendo com SENADORES, CHEFE, CHEFE e vagas vazias na RESIDÊNCIA/PALÁCIO, tomará a aldeia.

Para construir uma WW, você deve possuir um plano (você = o proprietário da vila WW) do nível 0 ao 50, do nível 51 ao 100 você precisa de um plano adicional em sua aliança! Dois planos na conta da aldeia WW não funcionariam!

Os planos de construção podem ser conquistados imediatamente quando aparecem no servidor.

Haverá uma contagem regressiva no jogo, mostrando a hora exata do lançamento, '.(5 / SPEED).' dias antes do lançamento.');

//Building Plans
define('WILL_SPAWN_IN', 'irá desovar em');
define('PLAN', 'Plano de Construção Antigo');
define('PLANVILLAGE', 'Plano de construção da WW');
define('PLAN_DESC', 'Com este antigo plano de construção você poderá construir a Maravilha do Mundo até o nível 50. Para construir ainda mais, sua aliança deve conter pelo menos dois planos.');
define('PLAN_INFO', '<h1><b>Planos de construção da maravilha mundial</b></h1>


Há muitas luas, as tribos do Travian foram surpreendidas pelo retorno imprevisto dos Natars. Esta tribo, desde tempos imemoriais, superando tudo em sabedoria, poder e glória, estava prestes a incomodar os livres novamente. Assim, eles colocaram todos os seus esforços para preparar uma última guerra contra os Natars e vencê-los para sempre. Muitos pensaram nas chamadas &#39;Maravilhas do Mundo&#39;, uma construção de muitas lendas, como a única solução. Foi dito que isso tornaria qualquer um invencível depois de concluído. Em última análise, tornando os construtores os governantes e conquistadores de todo o Travian conhecido.

No entanto, também foi dito que seriam necessários planos de construção para construir tal edifício. Devido a este fato, os arquitetos elaboraram planos astutos sobre como armazená-los com segurança. Depois de um tempo, era possível ver edifícios semelhantes a templos em muitas cidades e metrópoles - as Câmaras do Tesouro (Tesouros).

Infelizmente, ninguém - nem mesmo os sábios e versados ​​- sabia onde encontrar esses planos de construção. Quanto mais as pessoas tentavam localizá-los, mais parecia que eram apenas lendas.

Hoje, porém, este último segredo será revelado. As privações e esforços do passado não terão sido em vão, pois hoje batedores de diversas tribos obtiveram com sucesso o paradeiro dos planos de construção. Bem guardados pelos Natars, eles estão escondidos em vários oásis que podem ser encontrados por todo o Travian. Somente os heróis mais valentes serão capazes de garantir tal plano e trazê-lo para casa em segurança para que a construção possa começar.

No final, veremos se as tribos livres do Travian conseguem mais uma vez enganar os Natars e derrotá-los de uma vez por todas. Não seja tão tolo a ponto de presumir que os Natars partirão sem lutar!

<img src="/img/x.gif" class="WWBuildingPlansAnnouncement" title="'.PLAN.'" alt="'.PLAN.'">

Para roubar um conjunto de Planos de Construção dos Natars, as seguintes coisas devem acontecer:
- Você deve atacar a vila (NÃO invadir!)
- Você deve VENCER o ataque
- Você deve DESTRUIR a Câmara do Tesouro (Tesouro)
- Seu Herói DEVE estar nesse ataque, pois ele é o único que pode carregar os Planos de Construção
- Uma Câmara do Tesouro (Tesouro) de nível 10 vazia DEVE estar na vila de onde veio o ataque
NOTA: Se os critérios acima não forem atendidos durante o ataque, o próximo ataque à aldeia que atender aos critérios acima levará em consideração os Planos de Construção.



Para construir uma Câmara do Tesouro (Tesouro), você precisará de um Edifício Principal nível 10 e a vila NÃO DEVE conter uma Maravilha do Mundo.

Para construir uma Maravilha Mundial, você deve possuir os Planos de Construção (você = o Proprietário da Vila Maravilha do Mundo) do nível 0 ao 50, e depois do nível 51 ao 100 você precisará de um conjunto adicional de Planos de Construção em sua Aliança! Dois conjuntos de planos de construção na conta World Wonder Village não funcionarão!');

//Admin setting - Admin/Templates/config.tpl & editServerSet.tpl
define('EDIT_BACK', 'Voltar');
define('SERV_CONFIG', 'Configuração do servidor');
define('SERV_SETT', 'Configurações do servidor');
define('EDIT_SERV_SETT', 'Editar configurações do servidor');
define('SERV_VARIABLE', 'Variável');
define('SERV_VALUE', 'Valor');
define('CONF_SERV_NAME', 'Nome do servidor');
define('CONF_SERV_NAME_TOOLTIP', 'Nome do servidor do jogo.');
define('CONF_SERV_STARTED', 'Servidor iniciado');
define('CONF_SERV_STARTED_TOOLTIP', 'Hora em que o servidor do jogo foi iniciado. Este parâmetro não pode ser alterado no servidor de jogo instalado.');
define('CONF_SERV_TIMEZONE', 'Fuso horário do servidor');
define('CONF_SERV_TIMEZONE_TOOLTIP', 'Fuso horário do servidor do jogo.');
define('CONF_SERV_LANG', 'Linguagem');
define('CONF_SERV_LANG_TOOLTIP', 'O idioma usado no painel de administração e para todos no servidor do jogo por padrão.');
define('CONF_SERV_SERVSPEED', 'Velocidade do servidor');
define('CONF_SERV_SERVSPEED_TOOLTIP', 'A velocidade do servidor do jogo. Quanto maior a velocidade do servidor do jogo, mais rápido todos os edifícios são construídos, os estudos e melhorias nas ferrarias são realizados, as tropas são construídas rapidamente e a produtividade de todos os recursos aumenta.');
define('CONF_SERV_TROOPSPEED', 'Velocidade da tropa');
define('CONF_SERV_TROOPSPEED_TOOLTIP', 'Velocidade de movimentação das tropas no servidor do jogo. Quanto maior este indicador, mais rápido as tropas se movem pelo mapa.');
define('CONF_SERV_EVASIONSPEED', 'Velocidade de Evasão');
define('CONF_SERV_EVASIONSPEED_TOOLTIP', 'A velocidade de evasão é o tempo que as tropas passam na estrada para voltar para casa após escapar de um ataque.');
define('CONF_SERV_STORMULTIPLER', 'Multiplicador de armazenamento');
define('CONF_SERV_STORMULTIPLER_TOOLTIP', 'Um multiplicador para a capacidade de armazenamento do armazém e celeiro. O valor 1 é igual à capacidade de 80.000 de cada recurso no nível máximo. Se você definir o valor como 2, a capacidade no nível máximo será de 160.000 de cada recurso.<br><b>Nota:</b> a quantidade de recursos que serão gerados por oásis desocupados para roubo depende deste valor. O padrão é 800. Se você definir o valor como 2, o número máximo para cada recurso gerado será 1.600.');
define('CONF_SERV_TRADCAPACITY', 'Capacidade do comerciante');
define('CONF_SERV_TRADCAPACITY_TOOLTIP', 'Um multiplicador para a capacidade de recursos que pode ser transportada por um comerciante. O valor de 1 equivale a 500 capacidade para os romanos, 750 para os gauleses, 1000 para os teutões. Se você definir o valor como 2, a capacidade dos recursos transferidos dobrará de acordo, 1.000, 1.500, 2.000.');
define('CONF_SERV_CRANCAPACITY', 'Capacidade extra');
define('CONF_SERV_CRANCAPACITY_TOOLTIP', 'Um multiplicador para a capacidade de recursos em Cranny, que pode ser salva de roubos. O valor de 1 é igual a 1.000 para romanos e teutões, 2.000 para gauleses. Se você definir o valor como 2, a capacidade do Cranny dobrará para 2.000 e 4.000, respectivamente.');
define('CONF_SERV_TRAPCAPACITY', 'Capacidade do caçador');
define('CONF_SERV_TRAPCAPACITY_TOOLTIP', 'Um multiplicador para a capacidade da armadilha dos gauleses, que pode capturar soldados inimigos antes mesmo de atacar a aldeia. O valor de 1 é igual à capacidade de 400 no nível 20 de construção. Se você definir o valor como 2, a capacidade será 800.');
define('CONF_SERV_NATUNITSMULTIPLIER', 'Multiplicador de unidades Natars');
define('CONF_SERV_NATUNITSMULTIPLIER_TOOLTIP', 'Este parâmetro é responsável pelo número de tropas de Natars, em artefatos e aldeias da WW.');
define('CONF_SERV_NATARS_SPAWN_TIME', 'Nascimento de Natares');
define('CONF_SERV_NATARS_SPAWN_TIME_TOOLTIP', 'Depois de quanto tempo Natars e artefatos aparecerão a partir da data de início do servidor, em dias');
define('CONF_SERV_NATARS_WW_SPAWN_TIME', 'Surgimento das Maravilhas do Mundo');
define('CONF_SERV_NATARS_WW_SPAWN_TIME_TOOLTIP', 'Depois de quanto tempo as aldeias da WW irão aparecer a partir da data de início do servidor, em dias');
define('CONF_SERV_NATARS_WW_BUILDING_PLAN_SPAWN_TIME', 'Surgimento do plano de construção da WW');
define('CONF_SERV_NATARS_WW_BUILDING_PLAN_SPAWN_TIME_TOOLTIP', 'Depois de quanto tempo os planos de construção da WW aparecerão a partir da data de início do servidor, em dias');
define('CONF_SERV_MAPSIZE', 'Tamanho do mapa');
define('CONF_SERV_MAPSIZE_TOOLTIP', 'O tamanho do mapa do mundo do jogo. Não pode ser alterado em um servidor de jogo já instalado.');
define('CONF_SERV_VILLEXPSPEED', 'Velocidade de expansão da vila');
define('CONF_SERV_VILLEXPSPEED_TOOLTIP', 'Velocidade, que afeta a expansão do império. Com uma velocidade lenta são necessários mais pontos de cultura para fundar uma nova aldeia, com uma velocidade rápida o número necessário de pontos de cultura é reduzido.');
define('CONF_SERV_BEGINPROTECT', 'Proteção para iniciantes');
define('CONF_SERV_BEGINPROTECT_TOOLTIP', 'Proteção, que proíbe um certo tempo para atacar as aldeias de novos jogadores.');
define('CONF_SERV_REGOPEN', 'Cadastro aberto');
define('CONF_SERV_REGOPEN_TOOLTIP', 'Permite habilitar (Verdadeiro) ou desabilitar (Falso) o cadastro de jogadores no servidor do jogo.');
define('CONF_SERV_ACTIVMAIL', 'E-mail de ativação');
define('CONF_SERV_ACTIVMAIL_TOOLTIP', 'Se habilitado (Sim), durante o cadastro será necessário confirmar o endereço de e-mail. Se desabilitado (Não) não requer confirmação de e-mail.');
define('CONF_SERV_QUEST', 'Busca');
define('CONF_SERV_QUEST_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a missão no servidor do jogo.');
define('CONF_SERV_QTYPE', 'Tipo de missão');
define('CONF_SERV_QTYPE_TOOLTIP', 'O tipo de missão pode ser oficial, que é um pouco mais curto, e estendido, que é mais longo.');
define('CONF_SERV_DLR', 'Demolir - Nível necessário');
define('CONF_SERV_DLR_TOOLTIP', 'O nível exigido do edifício principal, no qual pode ser realizada a demolição de edifícios na aldeia.');
define('CONF_SERV_WWSTATS', 'Maravilha do Mundo - Estatísticas');
define('CONF_SERV_WWSTATS_TOOLTIP', 'Habilite (Verdadeiro) ou desabilite (Falso) a exibição nas estatísticas das aldeias com Maravilha do Mundo.');
define('CONF_SERV_NTRTIME', 'Tempo de regeneração das tropas da natureza');
define('CONF_SERV_NTRTIME_TOOLTIP', 'Tempo após o qual as tropas naturais serão restauradas nos oásis.');
define('CONF_SERV_OASIS_WOOD_PROD_MULT', 'Multiplicador de produção de madeira Oasis');
define('CONF_SERV_OASIS_WOOD_PROD_MULT_TOOLTIP', 'A produção de oásis de madeira base');
define('CONF_SERV_OASIS_CLAY_PROD_MULT', 'Multiplicador de produção de argila Oasis');
define('CONF_SERV_OASIS_CLAY_PROD_MULT_TOOLTIP', 'A produção de oásis de argila base');
define('CONF_SERV_OASIS_IRON_PROD_MULT', 'Multiplicador de produção de ferro Oasis');
define('CONF_SERV_OASIS_IRON_PROD_MULT_TOOLTIP', 'A produção básica de oásis de ferro');
define('CONF_SERV_OASIS_CROP_PROD_MULT', 'Multiplicador de produção agrícola Oasis');
define('CONF_SERV_OASIS_CROP_PROD_MULT_TOOLTIP', 'A produção de oásis de culturas básicas');
define('CONF_SERV_MEDALINTERVAL', 'Intervalo de medalhas');
define('CONF_SERV_MEDALINTERVAL_TOOLTIP', 'O intervalo de tempo para emissão de medalhas para os melhores jogadores e alianças. Caso este parâmetro seja alterado no servidor instalado, o intervalo de tempo muda após a posterior emissão das medalhas.');
define('CONF_SERV_TOURNTHRES', 'Limite do torneio');
define('CONF_SERV_TOURNTHRES_TOOLTIP', 'O número de quadrados no mapa do jogo, após os quais o Tournament Square começará a funcionar.');
define('CONF_SERV_GWORKSHOP', 'Ótima Oficina');
define('CONF_SERV_GWORKSHOP_TOOLTIP', 'Habilite (Verdadeiro) ou desabilite (Falso) o uso de uma Grande Oficina no jogo.');
define('CONF_SERV_NATARSTAT', 'Mostrar Natars nas estatísticas');
define('CONF_SERV_NATARSTAT_TOOLTIP', 'Habilite (Verdadeiro) ou desabilite (Falso) a exibição da conta Natars nas estatísticas.');
define('CONF_SERV_PEACESYST', 'Sistema de paz');
define('CONF_SERV_PEACESYST_TOOLTIP', 'Habilite ou desabilite o sistema Peace. Quando o sistema de paz estiver ativado, os jogadores poderão atacar uns aos outros, mas em vez de qualquer ação nos relatórios haverá uma inscrição de felicitações. As tropas não morrerão de fome.');
define('CONF_SERV_GRAPHICPACK', 'Pacote Gráfico');
define('CONF_SERV_GRAPHICPACK_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a capacidade de usar o pacote gráfico.');
define('CONF_SERV_ERRORREPORT', 'Relatório de erros');
define('CONF_SERV_ERRORREPORT_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição de relatórios de erros no servidor do jogo.');

//Admin setting - Admin/Templates/config.tpl & editPlusSet.tpl
define('PLUS_LOGO', '<b><font color="#71D000">P</font><font color="#FF6F0F">l</font><font color="#71D000">você</font><font color="#FF6F0F">s</font></b>');
define('PLUS_CONFIGURATION', PLUS_LOGO.'Configuração');
define('PLUS_SETT', PLUS_LOGO.'Configurações');
define('EDIT_PLUS_SETT', 'Editar'.PLUS_LOGO.'Contexto');
define('EDIT_PLUS_SETT1', 'Editar configuração PLUS');
define('CONF_PLUS_PAYPALEMAIL', 'Endereço de e-mail do <a href="https://www.paypal.com" target="_blank">PayPal</a>');
define('CONF_PLUS_PAYPALEMAIL_TOOLTIP', 'O endereço de e-mail especificado no registro no PayPal.<br><font color="red"><b>Deve ser uma conta Business ou Premier!</b></font>');
define('CONF_PLUS_CURRENCY', 'Moeda de pagamento');
define('CONF_PLUS_CURRENCY_TOOLTIP', 'A moeda a ser usada para pagamento.');
define('CONF_PLUS_PACKAGEGOLDA', 'Pacote &#34;A&#34; Quantidade de ouro');
define('CONF_PLUS_PACKAGEGOLDA_TOOLTIP', 'A quantidade de ouro emitida para o pagamento do pacote &#34;A&#34;.');
define('CONF_PLUS_PACKAGEPRICEA', 'Pacote &#34;A&#34; Quantidade de preço');
define('CONF_PLUS_PACKAGEPRICEA_TOOLTIP', 'O valor necessário para pagar o custo do pacote &#34;A&#34;.');
define('CONF_PLUS_PACKAGEGOLDB', 'Pacote &#34;B&#34; Quantidade de ouro');
define('CONF_PLUS_PACKAGEGOLDB_TOOLTIP', 'A quantidade de ouro emitida para o pagamento do pacote &#34;B&#34;.');
define('CONF_PLUS_PACKAGEPRICEB', 'Pacote &#34;B&#34; Quantidade de preço');
define('CONF_PLUS_PACKAGEPRICEB_TOOLTIP', 'O valor necessário para pagar o custo do pacote &#34;B&#34;.');
define('CONF_PLUS_PACKAGEGOLDC', 'Pacote &#34;C&#34; Quantidade de ouro');
define('CONF_PLUS_PACKAGEGOLDC_TOOLTIP', 'A quantidade de ouro emitida para o pagamento do pacote &#34;C&#34;.');
define('CONF_PLUS_PACKAGEPRICEC', 'Pacote &#34;C&#34; Quantidade de preço');
define('CONF_PLUS_PACKAGEPRICEC_TOOLTIP', 'O valor necessário para pagar o custo do pacote &#34;C&#34;.');
define('CONF_PLUS_PACKAGEGOLDD', 'Pacote &#34;D&#34; Quantidade de ouro');
define('CONF_PLUS_PACKAGEGOLDD_TOOLTIP', 'A quantidade de ouro emitida para o pagamento do pacote &#34;D&#34;.');
define('CONF_PLUS_PACKAGEPRICED', 'Pacote &#34;D&#34; Quantidade de preço');
define('CONF_PLUS_PACKAGEPRICED_TOOLTIP', 'O valor necessário para pagar o custo do pacote &#34;D&#34;.');
define('CONF_PLUS_PACKAGEGOLDE', 'Pacote &#34;E&#34; Quantidade de ouro');
define('CONF_PLUS_PACKAGEGOLDE_TOOLTIP', 'A quantidade de ouro emitida para o pagamento do pacote &#34;E&#34;.');
define('CONF_PLUS_PACKAGEPRICEE', 'Pacote &#34;E&#34; Quantidade de preço');
define('CONF_PLUS_PACKAGEPRICEE_TOOLTIP', 'O valor necessário para pagar o custo do pacote &#34;E&#34;.');
define('CONF_PLUS_ACCDURATION', PLUS_LOGO.'duração da conta');
define('CONF_PLUS_ACCDURATION_TOOLTIP', 'A duração da função do jogo'.PLUS_LOGO.'para a conta no momento da ativação pelo jogador.');
define('CONF_PLUS_PRODUCTDURATION', '+25%de duração da produção');
define('CONF_PLUS_PRODUCTDURATION_TOOLTIP', 'A duração da função de jogo +25%da duração da produção da conta no momento da ativação pelo jogador.');

//Admin setting - Admin/Templates/config.tpl & editLogSet.tpl
define('LOG_SETT', 'Configurações de registro');
define('EDIT_LOG_SETT', 'Editar configuração de registro');
define('CONF_LOG_BUILD', 'Construção de registro');
define('CONF_LOG_BUILD_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição de logs de construção de edifícios na aldeia.');
define('CONF_LOG_TECHNOLOGY', 'Tecnologia de registro');
define('CONF_LOG_TECHNOLOGY_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição de registros para melhorar as tropas no Ferreiro e no Arsenal.');
define('CONF_LOG_LOGIN', 'Registrar login');
define('CONF_LOG_LOGIN_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição dos registros de login dos jogadores no jogo.');
define('CONF_LOG_GOLD', 'Registro de Ouro');
define('CONF_LOG_GOLD_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição de registros de uso de ouro no jogo pelos jogadores.');
define('CONF_LOG_ADMIN', 'Administrador de registros');
define('CONF_LOG_ADMIN_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição de logs de ações do administrador no painel de controle.');
define('CONF_LOG_WAR', 'Guerra de toras');
define('CONF_LOG_WAR_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição de logs de ataques aos jogadores no jogo.');
define('CONF_LOG_MARKET', 'Mercado de toras');
define('CONF_LOG_MARKET_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição dos logs de utilização do mercado no jogo pelos jogadores.');
define('CONF_LOG_ILLEGAL', 'Registro ilegal');
define('CONF_LOG_ILLEGAL_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) a exibição de logs ilegais. (não sei exatamente o que é)');

//Admin setting - Admin/Templates/config.tpl & editNewsboxSet.tpl
define('NEWSBOX_SETT', 'Configurações da caixa de notícias');
define('EDIT_NEWSBOX_SETT', 'Editar configuração da caixa de notícias');
define('EDIT_NEWSBOX1', 'Caixa de notícias 1');
define('EDIT_NEWSBOX1_TOOLTIP', 'Habilitar ou desabilitar a exibição da Newsbox 1. Exibida na página de autorização e nas páginas do jogo.');
define('EDIT_NEWSBOX2', 'Caixa de notícias 2');
define('EDIT_NEWSBOX2_TOOLTIP', 'Habilite ou desabilite a exibição da Newsbox 2. Exibida na página de autorização e nas páginas do jogo.');
define('EDIT_NEWSBOX3', 'Caixa de notícias 3');
define('EDIT_NEWSBOX3_TOOLTIP', 'Habilite ou desabilite a exibição da Newsbox 3. Exibida na página de autorização e nas páginas do jogo.');

//Admin setting - Admin/Templates/config.tpl SQL Settings
define('SQL_SETTINGS', 'Configurações SQL');
define('CONF_SQL_HOSTNAME', 'Nome do host');
define('CONF_SQL_HOSTNAME_TOOLTIP', 'O nome do servidor onde o MySQL é iniciado (por padrão é: localhost).');
define('CONF_SQL_PORT', 'Porta');
define('CONF_SQL_PORT_TOOLTIP', 'Porta MySQL para conexão remota. A porta padrão para conexão é: 3306.');
define('CONF_SQL_DBUSER', 'Nome de usuário do banco de dados');
define('CONF_SQL_DBUSER_TOOLTIP', 'O nome de usuário para se conectar ao banco de dados.');
define('CONF_SQL_DBPASS', 'Senha do banco de dados');
define('CONF_SQL_DBPASS_TOOLTIP', 'Senha do usuário para se conectar ao banco de dados.');
define('CONF_SQL_DBNAME', 'Nome do banco de dados');
define('CONF_SQL_DBNAME_TOOLTIP', 'Nome do banco de dados ao qual você está se conectando.');
define('CONF_SQL_TBPREFIX', 'Prefixo da tabela');
define('CONF_SQL_TBPREFIX_TOOLTIP', 'O prefixo usado para as tabelas do banco de dados.');
define('CONF_SQL_DBTYPE', 'Tipo de banco de dados');
define('CONF_SQL_DBTYPE_TOOLTIP', 'O tipo de banco de dados usado.');

//Admin setting - Admin/Templates/config.tpl & editExtraSet.tpl
define('EXTRA_SETT', 'Configurações extras');
define('EDIT_EXTRA_SETT', 'Editar configurações extras');
define('CONF_EXTRA_LIMITMAIL', 'Limitar caixa de correio');
define('CONF_EXTRA_LIMITMAIL_TOOLTIP', 'Habilite (Sim) ou desabilite (Não) o limite da caixa de correio.');
define('CONF_EXTRA_MAXMAIL', 'Número máximo de e-mails');
define('CONF_EXTRA_MAXMAIL_TOOLTIP', 'O número máximo de mensagens que cabem na caixa de correio.');

//Admin setting - Admin/Templates/config.tpl & editAdminInfo.tpl
define('ADMIN_INFO', 'Informações administrativas');
define('EDIT_ADMIN_INFO', 'Editar informações de administrador');
define('CONF_ADMIN_NAME', 'Nome do administrador');
define('CONF_ADMIN_NAME_TOOLTIP', 'Nome da conta do administrador.');
define('CONF_ADMIN_EMAIL', 'E-mail do administrador');
define('CONF_ADMIN_EMAIL_TOOLTIP', 'O endereço de e-mail da conta do administrador.');
define('CONF_ADMIN_SHOWSTATS', 'Incluir administrador nas estatísticas');
define('CONF_ADMIN_SHOWSTATS_TOOLTIP', 'Habilite (Verdadeiro) ou desabilite (Falso) a exibição da conta do administrador nas estatísticas gerais dos jogadores.');
define('CONF_ADMIN_SUPPMESS', 'Incluir mensagens de suporte');
define('CONF_ADMIN_SUPPMESS_TOOLTIP', 'Habilite (Verdadeiro) ou desabilite (Falso) o envio de mensagens para a caixa postal do administrador endereçada ao Suporte.');
define('CONF_ADMIN_RAIDATT', 'Permitir invasão e ataque');
define('CONF_ADMIN_RAIDATT_TOOLTIP', 'Habilite (Verdadeiro) ou desabilite (Falso) a capacidade de invadir e atacar um administrador.');

/*
|--------------------------------------------------------------------------
|   Index
|--------------------------------------------------------------------------
*/

$lang['index'][0][1] = 'Bem-vindo ao'.SERVER_NAME;
$lang['index'][0][2] = 'Manual';
$lang['index'][0][3] = 'Jogue agora, de graça!';
$lang['index'][0][4] = 'O que é'.SERVER_NAME;
$lang['index'][0][5] = SERVER_NAME.'é um <b>jogo de navegador</b> que apresenta um mundo antigo envolvente com milhares de outros jogadores reais.</p><p>É <strong>jogo gratuito</strong> e <strong>não requer downloads</strong>.';
$lang['index'][0][6] = 'Clique aqui para jogar'.SERVER_NAME;
$lang['index'][0][7] = 'Total de jogadores';
$lang['index'][0][8] = 'Jogadores ativos';
$lang['index'][0][9] = 'Jogadores on-line';
$lang['index'][0][10] = 'Sobre o jogo';
$lang['index'][0][11] = 'Você começará como chefe de uma pequena vila e embarcará em uma missão emocionante.';
$lang['index'][0][12] = 'Construa aldeias, trave guerras ou estabeleça rotas comerciais com os seus vizinhos.';
$lang['index'][0][13] = 'Jogue com e contra milhares de outros jogadores reais e conquiste o mundo do Travian.';
$lang['index'][0][14] = 'Notícias';
$lang['index'][0][15] = 'FAQ';
$lang['index'][0][16] = 'Capturas de tela';
$lang['forum'] = 'Fórum';
$lang['register'] = 'Cadastre-se';
$lang['login'] = 'Conecte-se';
$lang['screenshots']['title1'] = 'Aldeia';
$lang['screenshots']['desc1'] = 'Edifício da aldeia';
$lang['screenshots']['title2'] = 'Recurso';
$lang['screenshots']['desc2'] = 'Os recursos da aldeia são madeira, argila, ferro e culturas';
$lang['screenshots']['title3'] = 'Mapa';
$lang['screenshots']['desc3'] = 'Localize sua vila no mapa';
$lang['screenshots']['title4'] = 'Construção de Construções';
$lang['screenshots']['desc4'] = 'Como construir um edifício ou nível de recurso';
$lang['screenshots']['title5'] = 'Relatório';
$lang['screenshots']['desc5'] = 'Seu relatório de ataque';
$lang['screenshots']['title6'] = 'Estatísticas';
$lang['screenshots']['desc6'] = 'Veja sua classificação nas estatísticas';
$lang['screenshots']['title7'] = 'Armas ou massa';
$lang['screenshots']['desc7'] = 'Você pode escolher jogar como militar ou econômico';
