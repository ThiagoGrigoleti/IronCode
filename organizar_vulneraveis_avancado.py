import os
import re

# --- CONFIGURAÇÕES ---
ARQUIVO_INPUT = "dataset_vulneravel_novo.txt"
PASTA_SAIDA = "dados_treinamento/vulneraveis"
PREFIXO_ARQUIVO = "vulneravel"
# ---------------------

def organizar_dataset_avancado():
    """
    Lê um arquivo .txt complexo, encontra todos os delimitadores (// N -),
    e extrai o conteúdo entre eles, procurando por código PHP em cada um.
    """
    print(f"--- Iniciando Processamento Avançado de: '{ARQUIVO_INPUT}' ---")

    if not os.path.exists(ARQUIVO_INPUT):
        print(f"\nERRO: Arquivo '{ARQUIVO_INPUT}' não encontrado!")
        return

    os.makedirs(PASTA_SAIDA, exist_ok=True)
    print(f"Arquivos serão adicionados em: '{PASTA_SAIDA}/'")

    # Encontra o maior número de arquivo existente para continuar a contagem
    contador_inicial = 0
    try:
        arquivos_existentes = [f for f in os.listdir(PASTA_SAIDA) if f.startswith(PREFIXO_ARQUIVO) and f.endswith(".php")]
        if arquivos_existentes:
            numeros = [int(re.search(r'_(\d+)\.php', f).group(1)) for f in arquivos_existentes if re.search(r'_(\d+)\.php', f)]
            if numeros:
                contador_inicial = max(numeros)
    except Exception as e:
        print(f"AVISO: Não foi possível verificar arquivos existentes. Começando do 1. Erro: {e}")

    print(f"Numeração de novos arquivos começará a partir de: {contador_inicial + 1}")

    with open(ARQUIVO_INPUT, 'r', encoding='utf-8', errors='ignore') as f:
        conteudo = f.read()

    # --- LÓGICA DE EXTRAÇÃO REFINADA ---
    # 1. Encontra a posição de todos os delimitadores no formato "// numero -"
    # A regex agora procura pelo padrão no início de uma linha (^), e pega a linha toda (.*$)
    delimitador_pattern = re.compile(r"^\s*//\s*\d+\s*-.*$", re.MULTILINE)
    delimitadores = list(delimitador_pattern.finditer(conteudo))

    if not delimitadores:
        print("\nERRO CRÍTICO: Nenhum delimitador no formato '// N -' foi encontrado no arquivo.")
        print("Verifique o conteúdo de '{ARQUIVO_INPUT}'. O script não pode continuar.")
        return

    # 2. Cria os snippets fatiando o conteúdo com base nas posições dos delimitadores
    snippets = []
    for i in range(len(delimitadores)):
        start_pos = delimitadores[i].start()
        # O fim de um snippet é o começo do próximo, ou o fim do arquivo se for o último
        end_pos = delimitadores[i+1].start() if i + 1 < len(delimitadores) else len(conteudo)
        snippets.append(conteudo[start_pos:end_pos])

    contador_arquivos_adicionados = 0
    print(f"Encontradas {len(snippets)} possíveis entradas para analisar...")

    for snippet_bruto in snippets:
        # 3. Para cada snippet, procura por um bloco de código que começa com '<?php'
        php_match = re.search(r"<\?php.*", snippet_bruto, re.DOTALL)

        if php_match:
            # 4. Se encontrou um bloco PHP, extrai e limpa
            codigo_php = php_match.group(0).strip()

            if not codigo_php.endswith("?>"):
                codigo_php += "\n?>"

            contador_inicial += 1
            nome_arquivo_saida = f"{PREFIXO_ARQUIVO}_{contador_inicial}.php"
            caminho_arquivo_saida = os.path.join(PASTA_SAIDA, nome_arquivo_saida)

            try:
                with open(caminho_arquivo_saida, 'w', encoding='utf-8') as f_out:
                    f_out.write(codigo_php)
                contador_arquivos_adicionados += 1
            except Exception as e:
                print(f"ERRO ao salvar o arquivo {nome_arquivo_saida}: {e}")

    print(f"\n--- Processo Concluído ---")
    print(f"Análise finalizada. {contador_arquivos_adicionados} novos arquivos de código PHP foram extraídos e salvos.")

if __name__ == "__main__":
    organizar_dataset_avancado()