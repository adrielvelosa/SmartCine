<?php 

require_once 'vendor/autoload.php';

use Unimar\TrabalhoGustavo\Cliente;
use Unimar\TrabalhoGustavo\Filme;
use Unimar\TrabalhoGustavo\Sessao;
use Unimar\TrabalhoGustavo\Ingresso;
use Unimar\TrabalhoGustavo\IngressoMeia;
use Unimar\TrabalhoGustavo\IngressoVip;

// FUNÇÕES AUXILIARES - CARDÁPIO

function exibirCardapio(): void {
    echo "\n=== CARDÁPIO CINEMA ===\n";

    echo "\n--- COMBOS ---\n";
    echo "1 - Combo Super (Pipoca Grande + 2 Refrigerantes Grandes)\n";
    echo "2 - Combo Casal (Pipoca Média + 2 Refrigerantes Médios)\n";
    echo "3 - Combo Individual (Pipoca Pequeno + 1 Refrigerante Pequeno)\n";

    echo "\n--- PIPOCAS ---\n";
    echo "4 - Pipoca Salgada\n";
    echo "5 - Pipoca Doce\n";
    echo "6 - Pipoca com Manteiga\n";

    echo "\n--- BEBIDAS ---\n";
    echo "7 - Refrigerante (Linha Coca-Cola, Guaraná)\n";
    echo "8 - Suco (Laranja, Uva, Morango)\n";
    echo "9 - Água Mineral (com ou sem gás)\n";

    echo "\n--- DOCES ---\n";
    echo "10 - Chocolate (Tablete)\n";
    echo "11 - M&M\n";

    echo "0 - SAIR DO CARDÁPIO\n";
}

function escolhaCardapio(string $opcaoCardapio): bool {
    switch ($opcaoCardapio) {
        case '1': echo "\n>> Você selecionou: 'Combo Super'\n"; break;
        case '2': echo "\n>> Você selecionou: 'Combo Casal'\n"; break;
        case '3': echo "\n>> Você selecionou: 'Combo Individual'\n"; break;
        case '4': echo "\n>> Você selecionou: 'Pipoca Salgada'\n"; break;
        case '5': echo "\n>> Você selecionou: 'Pipoca Doce'\n"; break;
        case '6': echo "\n>> Você selecionou: 'Pipoca com Manteiga'\n"; break;
        case '7': echo "\n>> Você selecionou: 'Refrigerante'\n"; break;
        case '8': echo "\n>> Você selecionou: 'Suco'\n"; break;
        case '9': echo "\n>> Você selecionou: 'Água Mineral'\n"; break;
        case '10': echo "\n>> Você selecionou: 'Chocolate'\n"; break;
        case '11': echo "\n>> Você selecionou: 'M&M'\n"; break;
        case '0': echo "\nSaindo do cardápio...\n"; return false; 
        default: echo "\nOpção inválida!\n"; break;
    }
    readline("Pressione Enter para continuar...");
    return true; 
}

// FUNÇÕES DE PRÉ-CADASTRO

function filmesPreCadastrados(): array {
    return [
        new Filme("Matrix", "2h16", 14),
        new Filme("Vingadores", "2h30", 12),
        new Filme("Toy Story", "1h30", 0),
        new Filme("Tropa de Elite", "1h40", 18),
        new Filme("Cidade de Deus", "2h35", 16),
        new Filme("O Auto da Compadecida", "3h45", 10),
    ];
}

function sessoesPreCadastradas(array $filmes): array {
    return [
        new Sessao($filmes[0], 1, "18:00", 30.00, []),
        new Sessao($filmes[0], 2, "20:30", 30.00, []),
        new Sessao($filmes[1], 3, "17:00", 35.00, []),
        new Sessao($filmes[1], 4, "21:00", 35.00, []),
        new Sessao($filmes[2], 5, "15:00", 28.00, []),
        new Sessao($filmes[2], 6, "19:00", 28.00, []),
        new Sessao($filmes[3], 7, "18:30", 32.00, []),
        new Sessao($filmes[3], 8, "21:30", 32.00, []),
        new Sessao($filmes[4], 9, "17:30", 38.00, []),
        new Sessao($filmes[4], 10, "20:00", 38.00, []),
        new Sessao($filmes[5], 11, "16:00", 25.00, []),
        new Sessao($filmes[5], 12, "19:30", 25.00, []),
    ];
}

// INICIALIZAÇÃO DE ARRAYS

$filmes = filmesPreCadastrados();
$clientes = [];
$sessoes = sessoesPreCadastradas($filmes);

// MENU PRINCIPAL

do {
    echo "\n=== MENU CINEMA ===\n";
    echo "1 - Listar Filmes\n";
    echo "2 - Cadastrar Cliente\n";
    echo "3 - Comprar Ingresso\n"; 
    echo "4 - Listar Sessões\n";  
    echo "5 - Cardápio\n";
    echo "6 - Editar Cliente\n";
    echo "7 - Remover Cliente\n";
    echo "0 - Sair\n";
    $opcao = (int) readline("Escolha uma opção: ");

    switch ($opcao) {

        // CASE 1 - LISTAR FILMES

        case 1:
            echo "\n=== FILMES DISPONÍVEIS ===\n";
            foreach ($filmes as $i => $filme) {
                echo ($i + 1) . " - " . $filme->getTitulo() 
                    . " | Duração: " . $filme->getDuracao() 
                    . " | Classificação: " . $filme->getClassificacao() . " anos\n";
            }
            readline("\nPressione Enter para voltar...");
            break;

        // CASE 2 - CADASTRAR CLIENTE

        case 2:
            $nome = readline("Nome: ");
            $sobrenome = readline("Sobrenome: ");
            $idade = (int)readline("Idade: ");
            $estudante = readline("É estudante? (s/n): ");
            $ehEstudante = (strtolower($estudante) === 's');
            $id = rand(1, 1000); 

            $clientes[] = new Cliente($idade, $nome, $sobrenome, $id, $ehEstudante);
            echo "Cliente cadastrado com sucesso!\n";
            $clientes[array_key_last($clientes)]->mostrarInformacoes();
            readline("Pressione Enter para voltar...");
            break;

        // CASE 3 - COMPRAR INGRESSO
        case 3:
            echo "\n=== COMPRAR INGRESSO ===\n";

            echo "Sessões Disponíveis:\n";
            foreach ($sessoes as $i => $sessao) {
                echo $i . " - " . $sessao->getFilme()->getTitulo()
                    . " (" . $sessao->getHorario() . ") - R$ " . number_format($sessao->getValorBase(), 2, ',', '.') . "\n";
            }
            $idxSessao = (int) readline("Escolha a sessão: ");
            if (!isset($sessoes[$idxSessao])) {
                echo "Sessão inválida.\n"; break;
            }
            $sessaoEscolhida = $sessoes[$idxSessao];

            echo "\nClientes Cadastrados:\n";
            foreach ($clientes as $i => $cliente) {
                echo $i . " - ";
                $cliente->mostrarInformacoes();
            }
            $idxCliente = (int) readline("Escolha o cliente: ");
            if (!isset($clientes[$idxCliente])) {
                echo "Cliente inválido.\n"; break;
            }
            $clienteEscolhido = $clientes[$idxCliente];

            $temDireitoMeia = ($clienteEscolhido->getIdade() < 18 || $clienteEscolhido->getEhEstudante());

            echo "\nCliente: " . $clienteEscolhido->getNomeCompleto() . "\n";
            if ($temDireitoMeia) {
                echo "Este cliente tem direito a Meia-Entrada!\n";
            }

            echo "Escolha o tipo de ingresso:\n";
            echo "1 - Inteira\n";
            echo "2 - Meia-Entrada\n";
            echo "3 - VIP\n";
            $tipoIngresso = (int) readline("Opção: ");

            $pedidoFinal = null;

            switch ($tipoIngresso) {
                case 1:
                    $pedidoFinal = new Ingresso($sessaoEscolhida, $clienteEscolhido);
                    break;
                case 2:
                    if (!$temDireitoMeia) {
                        echo "ERRO: Este cliente não tem direito a meia-entrada.\n";
                    } else {
                        $pedidoFinal = new IngressoMeia($sessaoEscolhida, $clienteEscolhido);
                    }
                    break;
                case 3:
                    $pedidoFinal = new IngressoVip($sessaoEscolhida, $clienteEscolhido);
                    break;
                default:
                    echo "Opção inválida.\n";
            }

            if ($pedidoFinal) {
                $pedidoFinal->exibirResumoPedido();
            }

            readline("\nPressione Enter para voltar...");
            break;

        // CASE 4 - LISTAR SESSÕES

        case 4:
            echo "\n=== SESSÕES DISPONÍVEIS ===\n";
            foreach ($sessoes as $i => $sessao) {
                $filme = $sessao->getFilme();
                echo ($i + 1) . " - Filme: " . $filme->getTitulo() 
                    . " | Sala: " . $sessao->getSala() 
                    . " | Horário: " . $sessao->getHorario() 
                    . " | Classificação: " . $filme->getClassificacao() . " anos\n";
            }
            readline("\nPressione Enter para voltar...");
            break;

        // CASE 5 - CARDÁPIO

        case 5:
        do {
            exibirCardapio(); 
            $opcaoCardapio = readline("Digite o número do que deseja: ");
        } while (escolhaCardapio($opcaoCardapio)); 
            break;

        // CASE 6 - EDITAR CLIENTE
        case 6:
            echo "\n=== EDITAR CLIENTE ===\n";
            if (empty($cliente)) {
                echo "Nenhum cliente cadastrado para editar...\n";
                readline("Pressione Enter para voltar...");
                break;
            }

            foreach ($clientes as $i => $cliente) {
                echo $i . " - ";
                $cliente->mostrarInformacoes();
            }

            $idx = (int) readline("Digite o número do cliente para editar: ");

            if (!isset($clientes[$idx])) {
                echo "Cliente inválido!\n";
            } else {
                $clienteParaEditar = $clientes[$idx];
                echo "\nEditando: " . $clienteParaEditar->getNomeCompleto() . "\n";
                echo "(Pressione Enter sem digitar nada para manter o valor atual)\n";

                // EDITAR NOME
                $novoNome = readline("Novo Nome [Atual: " . $clienteParaEditar->getNome() . "]: ");
                if (!empty($novoNome)) {
                    $clienteParaEditar->setNome($novoNome); 
                }

                // EDITAR SOBRENOME
                $novoSobrenome = readline("Novo Sobrenome [Atual: " . $clienteParaEditar->getSobrenome() . "]: ");
                if (!empty($novoSobrenome)) {
                    $clienteParaEditar->setSobrenome($novoSobrenome);
                }

                // EDITAR IDADE
                $novaIdade = readline("Nova Idade [Atual: " . $clienteParaEditar->getIdade() . "]: ");
                if (!empty($novaIdade)) {
                    $clienteParaEditar->setIdade((int)$novaIdade);
                }

                // EDITAR STATUS DE ESTUDANTE
                $statusAtual = $clienteParaEditar->getEhEstudante() ? "Sim" : "Não";
                $novoStatus = readline("É estudante? (s/n) [Atual: $statusAtual]: ");
                if (!empty($novoStatus)) {
                    $ehEstudante = (strtolower($novoStatus) === 's');
                    $clienteParaEditar->setEhEstudante($ehEstudante);
                }

                echo "\nDados atualizados com sucesso!\n";
            }
            readline("Pressione Enter para voltar...");
            break;

            case 7:
            echo "\n=== REMOVER CLIENTE ===\n";

            if (empty($clientes)) {
                echo "Nenhum cliente cadastrado para remover.\n";
                readline("Pressione Enter para voltar...");
                break;
            }

            foreach ($clientes as $i => $cliente) {
                echo $i . " - "; 
                $cliente->mostrarInformacoes();
            }

            $idx = (int) readline("Digite o número do cliente para removerr: ");

            if (!isset($clientes[$idx])) {
                echo "Cliente inválido!\n";
            } else {
                $nomeRemovido = $clientes[$idx]->getNomeCompleto();
                
                // Confirmação de segurança
                $confirmacao = readline("Tem certeza que deseja remover $nomeRemovido? (s/n): ");
                
                if (strtolower($confirmacao) === 's') {
                    array_splice($clientes, $idx, 1);
                    echo "\nCliente $nomeRemovido excluído com sucesso!\n";
                } else {
                    echo "\nOperação cancelada.\n";
                }
            }
            readline("Pressione Enter para voltar...");
            break;


// CASE 0 - SAIR

        case 0:
            echo "--- Fim do sistema. Aproveite o Filme! ---\n";
            break;

        default:
            echo "Opção inválida!\n";
    }

} while ($opcao != 0);
