# MuscleTrack - Sistema de Gestão de Treinos

## 📋 Sobre o Projeto

O **MuscleTrack** é um sistema completo de gestão de treinos desenvolvido em PHP puro, criado para atender às necessidades de praticantes de musculação e personal trainers. O sistema oferece uma interface intuitiva e funcionalidades robustas para acompanhamento de progresso e gestão de rotinas de exercícios.

## ✨ Funcionalidades Principais

### 🔐 Sistema de Autenticação
- **Login e Cadastro**: Sistema seguro com hash de senhas
- **Sessões**: Gerenciamento de sessões PHP com segurança
- **Proteção de Rotas**: Middleware de autenticação para páginas privadas
- **Logout**: Encerramento seguro de sessões

### 💪 Gestão de Treinos
- **Dashboard Interativo**: Visão geral com estatísticas em tempo real
- **Criação de Treinos**: Interface intuitiva para criar novos treinos
- **Acompanhamento**: Visualização de progresso e estatísticas
- **Histórico**: Registro completo de treinos realizados
- **Status**: Controle de treinos planejados, em andamento e concluídos

### 👤 Perfil do Usuário
- **Informações Pessoais**: Gestão completa de dados do usuário
- **Dados Físicos**: Controle de altura, peso e cálculo automático de IMC
- **Objetivos**: Definição e acompanhamento de metas pessoais
- **Configurações**: Personalização da experiência do usuário

### 📊 Relatórios e Estatísticas
- **Métricas em Tempo Real**: Estatísticas atualizadas automaticamente
- **Progresso Visual**: Gráficos e indicadores de progresso
- **Taxa de Conclusão**: Acompanhamento de metas semanais
- **Tempo Total**: Controle de tempo dedicado aos treinos

## 🛠 Tecnologias Utilizadas

### Backend
- **PHP 8.1+**: Linguagem principal do sistema
- **SQLite**: Banco de dados leve e eficiente
- **PDO**: Interface segura para banco de dados
- **Sessions**: Gerenciamento nativo de sessões PHP

### Frontend
- **HTML5**: Estrutura semântica moderna
- **CSS3**: Estilização avançada com Flexbox e Grid
- **JavaScript ES6+**: Interatividade e validações
- **Design Responsivo**: Compatível com desktop e mobile

### Arquitetura
- **MVC Pattern**: Separação clara de responsabilidades
- **API RESTful**: Endpoints organizados para operações CRUD
- **OOP**: Programação orientada a objetos
- **PSR Standards**: Seguindo padrões PHP modernos

## 📁 Estrutura do Projeto

```
muscle-track-php/
├── api/                    # Endpoints da API
│   ├── auth.php           # Autenticação
│   └── workouts.php       # Gestão de treinos
├── assets/                # Recursos estáticos
│   ├── css/
│   │   └── style.css      # Estilos principais
│   ├── js/
│   │   └── main.js        # JavaScript principal
│   └── images/            # Imagens e ícones
├── classes/               # Classes PHP
│   ├── User.php          # Gestão de usuários
│   ├── Workout.php       # Gestão de treinos
│   └── Exercise.php      # Gestão de exercícios
├── config/               # Configurações
│   └── database.php      # Configuração do banco
├── includes/             # Arquivos incluídos
│   ├── header.php        # Cabeçalho comum
│   ├── footer.php        # Rodapé comum
│   └── auth.php          # Funções de autenticação
├── database/             # Banco de dados
│   └── muscle_track.db   # SQLite database
├── index.php             # Página inicial
├── login.php             # Página de login
├── dashboard.php         # Dashboard principal
├── progress.php          # Página de progresso
├── profile.php           # Perfil do usuário
├── logout.php            # Logout
└── README.md             # Documentação
```

## 🚀 Instalação e Configuração

### Pré-requisitos
- PHP 8.1 ou superior
- Extensões PHP: PDO, SQLite3
- Servidor web (Apache, Nginx) ou PHP built-in server

### Instalação

1. **Clone ou extraia o projeto**:
```bash
# Se usando Git
git clone [url-do-repositorio] muscle-track-php
cd muscle-track-php

# Ou extraia o arquivo ZIP
unzip muscle-track-php.zip
cd muscle-track-php
```

2. **Configure as permissões**:
```bash
chmod 755 -R .
chmod 666 database/muscle_track.db
```

3. **Inicie o servidor**:
```bash
# Usando PHP built-in server (desenvolvimento)
php -S localhost:8000

# Ou configure em Apache/Nginx (produção)
```

4. **Acesse o sistema**:
- URL: `http://localhost:8000`
- Email demo: `demo@muscletrack.com`
- Senha demo: `demo123`

## 🎨 Identidade Visual

### Paleta de Cores
- **Primária**: `#C53030` (Vermelho Muscle)
- **Secundária**: `#2D3748` (Cinza Escuro)
- **Accent**: `#48BB78` (Verde Sucesso)
- **Background**: `#F7FAFC` (Cinza Claro)
- **Texto**: `#1A202C` (Preto Suave)

### Tipografia
- **Fonte Principal**: Inter (Google Fonts)
- **Tamanhos**: 
  - Título: 2rem (32px)
  - Subtítulo: 1.5rem (24px)
  - Corpo: 1rem (16px)
  - Pequeno: 0.875rem (14px)

### Ícones
- Ícones personalizados criados especificamente para o projeto
- Estilo minimalista e moderno
- Cores consistentes com a paleta

## 📱 Responsividade

O sistema foi desenvolvido com **Mobile First**, garantindo:
- **Desktop**: Layout completo com sidebar e múltiplas colunas
- **Tablet**: Layout adaptado com navegação otimizada
- **Mobile**: Interface touch-friendly com bottom navigation
- **Breakpoints**: 768px (tablet) e 1024px (desktop)

## 🔒 Segurança

### Medidas Implementadas
- **Hash de Senhas**: Usando `password_hash()` e `password_verify()`
- **Proteção CSRF**: Tokens de segurança em formulários
- **Sanitização**: Limpeza de dados de entrada
- **Prepared Statements**: Prevenção contra SQL Injection
- **Validação**: Validação tanto no frontend quanto backend
- **Sessões Seguras**: Configuração segura de sessões PHP

### Boas Práticas
- Escape de output com `htmlspecialchars()`
- Validação de tipos de dados
- Controle de acesso baseado em sessões
- Logs de segurança (em desenvolvimento)

## 🧪 Testes

### Funcionalidades Testadas
- ✅ **Login/Logout**: Autenticação completa
- ✅ **Navegação**: Todas as páginas e rotas
- ✅ **CRUD Treinos**: Criar, visualizar, editar treinos
- ✅ **Perfil**: Atualização de dados pessoais
- ✅ **Responsividade**: Teste em diferentes dispositivos
- ✅ **Validações**: Formulários e entrada de dados
- ✅ **Segurança**: Proteção de rotas e dados

### Dados de Demonstração
O sistema inclui dados de exemplo:
- Usuário demo com treinos pré-cadastrados
- Estatísticas calculadas automaticamente
- Diferentes status de treinos (planejado, concluído)

## 🚀 Deploy e Produção

### Servidor Web
```apache
# .htaccess para Apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
    fastcgi_index index.php;
    include fastcgi_params;
}
```

### Configurações de Produção
1. **Desabilitar erros PHP** em produção
2. **Configurar HTTPS** obrigatório
3. **Backup automático** do banco de dados
4. **Monitoramento** de logs e performance
5. **Cache** de assets estáticos

## 📈 Melhorias Futuras

### Funcionalidades Planejadas
- **Exercícios Detalhados**: Biblioteca completa de exercícios
- **Planos de Treino**: Templates pré-definidos
- **Relatórios Avançados**: Gráficos e análises detalhadas
- **Integração**: APIs de dispositivos fitness
- **Social**: Compartilhamento e comunidade
- **Mobile App**: Aplicativo nativo

### Otimizações Técnicas
- **Cache**: Sistema de cache para performance
- **CDN**: Distribuição de assets estáticos
- **Database**: Migração para MySQL/PostgreSQL
- **API**: Versioning e documentação OpenAPI
- **Tests**: Cobertura completa de testes automatizados

## 🤝 Contribuição

### Como Contribuir
1. Fork o projeto
2. Crie uma branch para sua feature
3. Implemente as mudanças
4. Teste completamente
5. Submeta um Pull Request

### Padrões de Código
- **PSR-12**: Padrão de codificação PHP
- **Comentários**: Documentação clara em português
- **Commits**: Mensagens descritivas
- **Testes**: Cobertura para novas funcionalidades

## 📞 Suporte

### Documentação
- README.md (este arquivo)
- Comentários inline no código
- Documentação da API (em desenvolvimento)

### Contato
- **Desenvolvedor**: Equipe MuscleTrack
- **Email**: suporte@muscletrack.com
- **Versão**: 1.0.0
- **Licença**: MIT

## 📄 Licença

Este projeto está licenciado sob a Licença MIT - veja o arquivo LICENSE para detalhes.

---

**MuscleTrack** - Desenvolvido com 💪 para a comunidade fitness brasileira.

