🐳 Desafio Docker: Arquitetura de Microsserviços com Load Balancer
Este repositório contém a solução prática para o "Desafio de Projetos Docker", abordando a transição de um cenário monolítico para uma arquitetura de microsserviços. O projeto foi desenvolvido com base na Live Coding ministrada pelo instrutor Denilson Bonatti na Digital Innovation One (DIO).

📋 Sobre o Projeto
O objetivo principal deste projeto é demonstrar a orquestração de containers e o balanceamento de carga em um ambiente de microsserviços. A aplicação consiste em um formulário em PHP que insere dados aleatórios em um banco de dados MySQL, enquanto um servidor Nginx atua como Proxy Reverso / Load Balancer, distribuindo o tráfego entre múltiplas réplicas da aplicação PHP.

🛠️ Tecnologias e Ferramentas

Docker & Docker Compose: Para conteinerização e orquestração dos serviços.

Nginx (Alpine): Atuando como Proxy Reverso na porta 4500 e distribuindo a carga.

PHP 7.x (com Apache): Aplicação backend conectada ao banco de dados.

MySQL 5.7: Banco de dados relacional para persistência dos registros.

⚙️ Arquitetura
A infraestrutura foi definida inteiramente como código (docker-compose.yml) e é composta por:

Serviço db: Container do MySQL, provisionado automaticamente com o script banco.sql.

Serviço app: 3 réplicas do container PHP/Apache rodando o script index.php (com Prepared Statements e variáveis de ambiente).

Serviço proxy: Container do Nginx que recebe as requisições na porta 4500 e as redireciona para as réplicas da aplicação.