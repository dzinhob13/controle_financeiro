# 🚀 DLY - Gestão Financeira Pessoal

O **DLY** é uma aplicação web robusta desenvolvida para o controle de finanças pessoais, com foco em gestão de cartões de crédito, contas bancárias e controle de fluxo de caixa parcelado. 

---

## 📸 Demonstração (Screenshots)
![alt text](image-1.png)

User e senha: teste

*Abaixo, confira as principais interfaces do sistema:*

### 1. Dashboard Principal
Visão consolidada do saldo acumulado, faturas do mês atual e resumo de dívidas futuras.
![alt text](image2.png)

### 2. Gestão de Contas e Cartões
Listagem de instituições financeiras com saldo inicial e limite total.


### 3. Controle de Ganhos e Despesas
Lançamentos detalhados vinculados a contas específicas, com suporte a parcelamento automático.


### 4. Administração de Usuários
Controle de níveis de acesso (Admin/Comum) e edição de perfis.


---

![alt text](image3.png)

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8.x
- **Banco de Dados:** MySQL (MariaDB)
- **Frontend:** HTML5, CSS3, Bootstrap 5
- **Iconografia:** Bootstrap Icons
- **Segurança:** - `password_hash` para armazenamento de senhas.
  - `Prepared Statements` (MySQLi) contra SQL Injection.
  - Controle de sessão (`session_start`) por níveis de permissão.

---

## 🧠 Lógica de Programação e Diferenciais

O projeto foi construído com foco em **precisão matemática** e **experiência do usuário**:

- **Cálculo de Fatura Inteligente:** O sistema utiliza uma lógica de fechamento de fatura fixa (7 dias antes do vencimento). Se uma compra é feita após o fechamento, o sistema projeta automaticamente a primeira parcela para o mês seguinte.
- **Saldo Projetado Dinâmico:** O saldo não é apenas um número estático. Ele é recalculado em tempo real com a fórmula:
  $$Saldo = (Saldos\ Iniciais + Ganhos\ Acumulados) - Gastos\ Acumulados$$
- **Arquitetura Single-File (Painel):** O painel utiliza parâmetros `GET` para navegação e modais dinâmicos para edição, evitando múltiplos carregamentos de página e tornando a navegação mais fluida.

---

## 📂 Estrutura do Projeto

* `index.php`: Porta de entrada com autenticação.
* `painel.php`: Dashboard centralizado com todas as operações CRUD financeiras.
* `conexao.php`: Configuração central de acesso ao banco de dados com tratamento de erros customizado.
* `cadastrar.php`: Registro de novos usuários.