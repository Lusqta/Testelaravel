# Teste Prático - Laravel Text-to-Speech

Este projeto foi desenvolvido como um teste prático.
A aplicação permite que o usuário digite um texto, consome a API da **ElevenLabs** para convertê-lo em áudio e o reproduz na página.

---

## 🚀 Requisitos

*   PHP >= 8.2
*   Composer
*   Laravel >= 12.0
*   Uma conta na **ElevenLabs** (para a API Key)

---

## 🔧 Instalação e Execução

Siga os passos abaixo para rodar o projeto localmente.

1.  **Clone o repositório:**
    ```bash
    git clone https://github.com/seu-usuario/Testelaravel.git
    cd Testelaravel
    ```

2.  **Instale as dependências:**
    ```bash
    composer install
    ```

3.  **Configure o Ambiente:**
    *   Copie o arquivo `.env.example` para `.env`:
        ```bash
        cp .env.example .env
        ```
    *   Gere a chave da aplicação Laravel:
        ```bash
        php artisan key:generate
        ```
    *   Abra o arquivo `.env` e adicione sua chave da ElevenLabs no final:
        ```ini
        ELEVENLABS_API_KEY=sua_chave_secreta_da_elevenlabs_aqui
        ```

4.  **Rode o servidor:**
    *   Se estiver usando Laragon, apenas reinicie os serviços.
    *   Se não, use o Artisan:
        ```bash
        php artisan serve
        ```

5.  **Acesse o site:**
    *   Abra `http://testelaravel.test` (se estiver usando Laragon).
    *   Ou `http://127.0.0.1:8000` (se estiver usando `php artisan serve`).


