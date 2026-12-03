# Spacefy

**Reserva de salas de coworking sem conflito, em três passos.**

Um sistema enxuto de reservas para espaços compartilhados: os clientes veem o que está livre, reservam sozinhos pelo celular e a recepção acompanha o dia inteiro em uma única tela.

---

## Sobre o projeto

Espaços compartilhados costumam sofrer com o mesmo problema: planilhas, mensagens no WhatsApp e um calendário que ninguém confia. O resultado é reserva duplicada, sala ocupada sem aviso e recepção apagando incêndio.

O **Spacefy** nasce para resolver exatamente isso, com escopo pequeno e bem executado:

- catálogo público de espaços;
- calendário de disponibilidade que se atualiza sozinho;
- reserva em três passos, sem cadastro burocrático;
- uma regra anti-conflito que torna a reserva duplicada **impossível**;
- painel do dia para a recepção;
- confirmação e lembrete automáticos por e-mail.

A primeira versão atende **uma unidade piloto com 3 salas e 1 laboratório**, mas o modelo de dados já nasce preparado para crescer para novas unidades.

> Um projeto pequeno bem feito diz mais do que um projeto grande pela metade.

---

## Como funciona

```
┌──────────────┐      ┌──────────────┐      ┌──────────────┐
│  1. Escolhe  │ ───► │  2. Escolhe  │ ───► │ 3. Confirma  │
│   o espaço   │      │ data e hora  │      │  a reserva   │
└──────────────┘      └──────────────┘      └──────────────┘
                                                     │
                            ┌────────────────────────┘
                            ▼
                 ┌─────────────────────┐
                 │  E-mail + lembrete  │
                 │  Painel da recepção │
                 └─────────────────────┘
```

Em menos de um minuto, pelo celular, qualquer pessoa consegue reservar uma sala.

---

## Funcionalidades

### Vitrine de espaços
Página pública com foto, capacidade, recursos e preço de cada espaço. Rápida, responsiva e pensada primeiro para o celular — é por ali que a maioria das reservas acontece.

### Calendário de disponibilidade
Visão semanal por espaço, mostrando livre ou ocupado, com atualização em tempo real.

### Reserva em três passos
Escolher espaço → escolher data e horário → confirmar. Apenas nome, e-mail e WhatsApp. Sem cadastro, sem senha, sem atrito.

### Regra anti-conflito
O coração do sistema. Antes de confirmar, a aplicação verifica sobreposição de horários, duração mínima e fuso, e bloqueia qualquer reserva que colida com outra já existente. Avisa antes, nunca depois.

### Painel do dia
Área restrita da recepção, com login simples, mostrando a agenda completa do dia: quem reservou, em que horário, em qual espaço, com cancelamento em um clique.

### Confirmação automática
E-mail com os dados da reserva no momento da confirmação e lembrete na véspera — sem intervenção manual.

### Operação
Criação, edição e desativação de espaços e horários de funcionamento, além de bloqueio de períodos para manutenção.

---

## Fora do escopo (por enquanto)

Delimitar o escopo é o que mantém a entrega previsível. Ficam para uma próxima etapa:

- pagamento online (o sistema apenas registra o status **pago / não pago**);
- aplicativo nativo — o site responsivo resolve;
- múltiplas unidades na mesma instalação;
- relatórios e gráficos;
- assinaturas e planos mensais;
- integração com fechadura, Google Calendar e WhatsApp automático.

---

## Stack

| Camada | Tecnologia |
| --- | --- |
| Back-end | Laravel 13 (PHP 8.5) |
| Banco de dados | MariaDB |
| Front-end | Blade + Tailwind CSS 4 + Vite |
| E-mail | Serviço transacional via SMTP |
| Deploy | Servidor com PHP 8.5, MariaDB e HTTPS |

A stack é simples de manter e barata de operar. O banco relacional em MariaDB dá suporte natural às consultas de sobreposição de intervalos que sustentam a regra anti-conflito.

---

## Modelo de dados

Três entidades sustentam toda a lógica:

```
spaces      → id, nome, capacidade, recursos, preço, status
bookings    → id, space_id, cliente, contato, início, fim, status
blocks      → id, space_id, início, fim, motivo (manutenção)
```

A verificação de conflito acontece sobre intervalos de tempo no banco, garantindo que a regra valha mesmo com acessos simultâneos.

---

## Como rodar localmente

### Requisitos

- PHP 8.5 com extensões usuais (`pdo_mysql`, `mbstring`, `openssl`)
- Composer
- Node.js 20+ e npm
- MariaDB 10.6+ (ou MySQL 8+)

### Passos

```bash
# 1. Dependências
composer install
npm install

# 2. Ambiente
cp .env.example .env
php artisan key:generate
```

Ajuste o `.env` para apontar ao MariaDB:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spacefy
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 3. Banco e assets
php artisan migrate
npm run build
```

### Desenvolvimento

```bash
composer run dev
```

Sobe servidor, fila, logs e Vite em conjunto. A aplicação fica disponível em `http://localhost:8000`.

### Testes

```bash
php artisan test
```

---

## Critérios de sucesso

O projeto está pronto quando todas as respostas forem **sim**:

- [ ] É possível reservar uma sala em menos de 1 minuto pelo celular?
- [ ] É impossível duas pessoas reservarem o mesmo horário?
- [ ] A recepção vê e cancela o dia inteiro em uma tela só?
- [ ] O cliente recebe confirmação e lembrete sem intervenção manual?
- [ ] O site é bonito o suficiente para divulgar no Instagram?

---

## Roadmap de entrega

| Semana | Foco | Entrega |
| --- | --- | --- |
| **1** | Estrutura | Modelo de dados, autenticação, cadastro de espaços e base do calendário |
| **2** | O coração | Reserva em 3 passos, anti-conflito, painel do dia e e-mails |
| **3** | Acabamento | Responsivo, testes com reservas reais, deploy e treinamento |

**Entrega final:** aplicação no ar, código versionado e vídeo curto demonstrando o fluxo completo.

---

## Pronto para crescer

O desenho do projeto assume desde o início que novas unidades virão. Adicionar a segunda unidade não deve exigir reescrita — apenas cadastro e configuração.

---

## Licença

A definir.
