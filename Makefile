DOCKER_COMPOSE := docker compose
PHP := $(DOCKER_COMPOSE) run --rm php
K8S_NAMESPACE := architecture-lab
K8S_IMAGE := architecture-lab:local

.PHONY: build install shell composer validate lint cs cs-check analyse smoke sql check docker-build-ci k8s-build k8s-load-kind k8s-load-minikube k8s-check clean

build:
	$(DOCKER_COMPOSE) build

install:
	$(PHP) composer install

shell:
	$(PHP) bash

composer:
	$(PHP) composer $(filter-out $@,$(MAKECMDGOALS))

validate:
	$(PHP) composer composer:validate

lint:
	$(PHP) composer lint

cs:
	$(PHP) composer cs

cs-check:
	$(PHP) composer cs:check

analyse:
	$(PHP) composer analyse

smoke:
	$(PHP) composer smoke

sql:
	$(DOCKER_COMPOSE) up -d --wait database
	$(PHP) composer sql

check:
	$(PHP) composer check

docker-build-ci:
	docker build --target app -t $(K8S_IMAGE) .

k8s-build: docker-build-ci

k8s-load-kind:
	kind load docker-image $(K8S_IMAGE)

k8s-load-minikube:
	minikube image load $(K8S_IMAGE)

k8s-check:
	@kubectl cluster-info >/dev/null 2>&1 || (echo "No active Kubernetes cluster. Start Docker Desktop Kubernetes, kind, or minikube."; exit 1)
	kubectl apply -f deploy/k8s/namespace.yaml
	-kubectl delete job architecture-lab-check -n $(K8S_NAMESPACE) --ignore-not-found=true
	kubectl apply -f deploy/k8s/check-job.yaml
	kubectl wait --for=condition=complete job/architecture-lab-check -n $(K8S_NAMESPACE) --timeout=180s
	kubectl logs job/architecture-lab-check -n $(K8S_NAMESPACE)

clean:
	$(DOCKER_COMPOSE) down --remove-orphans

%:
	@:
