# 📞 Telefonia — Trabalho 04 (Design Patterns)

---

[![Desenvolvido por Caio Augusto Ledra](https://img.shields.io/badge/Desenvolvido%20por-Caio%20Augusto%20Ledra-007ACC?style=flat-square)](https://github.com/CaioAugustoLedra)  
[![Linguagem: PHP](https://img.shields.io/badge/Linguagem-PHP-777BB4?style=flat-square&logo=php)](https://www.php.net/)  
[![Gerenciador: Composer](https://img.shields.io/badge/Gerenciador-Composer-885630?style=flat-square&logo=composer)](https://getcomposer.org/)  
[![Testes: PHPUnit](https://img.shields.io/badge/Testes-PHPUnit-6E4C8D?style=flat-square&logo=php)](https://phpunit.de/)  
[![Design Patterns](https://img.shields.io/badge/Design%20Patterns-Strategy%20%7C%20Decorator%20%7C%20Observer-2C8EBB?style=flat-square)](https://refactoring.guru/design-patterns)  
[![Status: Concluído](https://img.shields.io/badge/Status-Concluído-brightgreen?style=flat-square)]()  
[![Compatibilidade: Termux/Linux](https://img.shields.io/badge/Compatibilidade-Termux%20%7C%20Linux-blue?style=flat-square)]() 

---

## ✨ Descrição do Projeto

Este projeto implementa um mini-sistema de telefonia utilizando padrões de projeto (Design Patterns) exigidos na disciplina.

O objetivo é modelar o funcionamento real de planos de telefonia, incluindo:

- Estratégias diferentes de cobrança (pré/pós-pago)  
- Compra de add-ons empilháveis  
- Notificações automáticas em limites de uso (80% e 100%)  
- Logger centralizado em Singleton  
- Testes completos com PHPUnit  
- Demonstração via CLI  

---

## 🎯 Problema do Domínio

✔️ **Planos com políticas distintas**  
- Pré-pago: cobra excedente por consumo.  
- Pós-pago: franquia e valores extras.  

✔️ **Add-ons adicionais**  
- Pacotes extras de dados  
- Zero-rating  
- Todos podem ser empilhados sem explodir a quantidade de classes → *Decorator*.  

✔️ **Monitoramento de uso**  
- Disparo de alertas ao atingir 80% e 100% do consumo  
- Observadores independentes → *Observer*.  

✔️ **Logger único**  
- Evita múltiplas instâncias e facilita debug → *Singleton*.  

---

## 🧩 Padrões de Projeto Utilizados

| Padrão     | Onde foi aplicado                     | Por quê |
|------------|---------------------------------------|---------|
| Strategy   | Políticas de cobrança (pré e pós-pago) | Permite trocar a lógica de cobrança dinamicamente |
| Decorator  | Add-ons (dados extra, zero-rating)     | Permite empilhar funcionalidades sem criar mil subclasses |
| Observer   | Notificações de uso                    | Observadores independentes, desacoplados |
| Singleton  | Logger da aplicação                    | Apenas uma instância gerenciando logs |

---

## 📂 Estrutura do Projeto

| Pasta / Arquivo   | Descrição |
|-------------------|-----------|
| app/              | Entrada CLI de demonstração |
| src/strategies/   | Strategy + BillingContext |
| src/decorators/   | Add-ons via Decorator |
| src/observers/    | Subject + Observers |
| src/infra/        | Logger Singleton |
| tests/            | PHPUnit com testes de todos os padrões |
| composer.json     | Dependências |

---

## 🛠️ Instalação e Execução

### 🧩 Pré-requisitos
- PHP 8+  
- Composer  
- Terminal/Termux ou CMD/Powershell  

---

### 🚀 1. Instalar Dependências
```bash
composer install
```

---

### ▶️ 2. Executar Demonstração (CLI)
```bash
php app/menu.php
```

Essa execução mostra um fluxo completo, incluindo:
- Definição de plano  
- Aplicação de add-ons  
- Cálculo da cobrança  
- Simulação de consumo  
- Notificações (80% e 100%)  
- Logs centralizados  

---

### 🧪 3. Rodar Testes Automatizados
Se der “Permission denied”, basta dar permissão:
```bash
chmod +x vendor/bin/phpunit
```

Depois:
```bash
vendor/bin/phpunit
```

Testes incluídos:
- Estratégias de cobrança  
- Empilhamento de add-ons  
- Observadores e notificações  
- Singleton do logger  

---

## 🧠 Diagrama do Sistema (Mermaid)

```mermaid
classDiagram
BillingContext --> PlanStrategyInterface
PlanStrategyInterface <|-- PrepaidStrategy
PlanStrategyInterface <|-- PostpaidStrategy

ChargeInterface <|-- BaseCharge    
AddonDecorator <|-- ExtraDataAddon    
AddonDecorator <|-- ZeroRatingAddon    

Subject <|-- UsageSubject    
ThresholdNotifier <|-- UsageObserver    

UsageSubject --> ThresholdNotifier : notify()
```

---

## 🎯 Funcionalidades do Sistema

| Funcionalidade            | Descrição |
|----------------------------|-----------|
| Cobrança dinâmica          | Cada plano calcula valores com estratégias diferentes |
| Add-ons empilháveis        | Decorator permite incluir vários extras sem complexidade |
| Notificações automáticas   | Observer envia alertas ao atingir limites |
| Logger único               | Todas as ações centralizadas em Singleton |
| Fluxo CLI completo         | Demonstração guiada do uso |
| Testes unitários           | Garantem funcionamento dos padrões |

---

## 🧪 Testes Implementados

✔️ **StrategyTest**  
- Troca de estratégias  
- Cálculo correto do valor final  

✔️ **DecoratorTest**  
- Empilhamento de add-ons  
- Aumento correto do valor  

✔️ **ObserverTest**  
- Notificação aos 80% e 100%  

✔️ **SingletonTest**  
- Garante unicidade do Logger  

---

## ⚠️ Limitações e Próximos Passos

| Limitação             | Possível melhoria |
|------------------------|-------------------|
| Prorrata simplificada  | Implementar cálculo real com datas |
| Notificações síncronas | Introduzir filas/event bus |
| Sem banco de dados     | Persistência real de planos e consumo |
| Sem interface gráfica  | Criar UI Web ou TUI via PHP CLI Tools |

---

## 👨‍💻 Desenvolvido por

**Caio Augusto Ledra**  
📧 caio.ledra@unidavi.edu.br  
📚 UNIDAVI — Trabalho 04 — Design Patterns
