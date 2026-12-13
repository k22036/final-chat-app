.PHONY: setup build start stop logs

setup:
	@if [ ! -f .env ]; then cp .env.example .env; fi
	@echo "Supabase用の .env を用意しました。Supabaseの接続情報を設定してから make start を実行してください。"

build:
	LOCAL_UID=$$(id -u) LOCAL_GID=$$(id -g) docker compose build

start: setup
	LOCAL_UID=$$(id -u) LOCAL_GID=$$(id -g) docker compose up --build

stop:
	docker compose down

logs:
	docker compose logs -f
