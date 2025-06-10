import os
import re

# --- CONFIGURAÇÕES ---
# Nome dos SEUS NOVOS arquivos .txt
ARQUIVO_VULNERAVEIS_NOVO = "dataset_vulneravel_novo.txt"
ARQUIVO_SEGUROS_NOVO = "dataset_seguro_novo.txt"

# Pastas de saída onde os arquivos .php serão adicionados
PASTA_SAIDA_VULNERAVEIS = "dados_treinamento/vulneraveis"
PASTA_SAIDA_SEGUROS = "dados_treinamento/seguros"
# ---------------------

def processar_novo_arquivo(arquivo_path: str, pasta_saida: str, prefixo_arquivo: str):
    """
    Lê um arquivo .txt, usa regex para encontrar todos os blocos de código PHP,
    e os salva como arquivos individuais na pasta de saída.
    """
    print(f"\nProcessando o novo arquivo de dataset: '{arquivo_path}'...")

    if not os.path.exists(arquivo_path):
        print(f"AVISO: Arquivo '{arquivo_path}' não encontrado. Pulando esta etapa.")
        return

    os.makedirs(pasta_saida, exist_ok=True)

    # Encontra o maior número de arquivo existente para continuar a contagem
    contador_inicial = 0
    try:
        arquivos_existentes = [f for f in os.listdir(pasta_saida) if f.startswith(prefixo_arquivo) and f.endswith(".php")]
        if arquivos_existentes:
            numeros = [int(re.search(r'_(\d+)\.php', f).group(1)) for f in arquivos_existentes if re.search(r'_(\d+)\.php', f)]
            if numeros:
                contador_inicial = max(numeros)
    except Exception as e:
        print(f"AVISO: Não foi possível verificar arquivos existentes, começando do 1. Erro: {e}")

    print(f"Numeração de novos arquivos começará a partir de: {contador_inicial + 1}")

    with open(arquivo_path, 'r', encoding='utf-8', errors='ignore') as f:
        conteudo = f.read()

    # --- LÓGICA DE EXTRAÇÃO MELHORADA ---
    # Em vez de dividir por linhas, procuramos ativamente por blocos válidos.
    # re.DOTALL faz com que o '.' também corresponda a quebras de linha.
    pattern = re.compile(r"<\?php.*?\?>", re.DOTALL)
    snippets = pattern.findall(conteudo)

    if not snippets:
        print(f"AVISO: Nenhum bloco de código no formato '<?php ... ?>' foi encontrado em {arquivo_path}.")
        return

    contador_arquivos_adicionados = 0
    for snippet in snippets:
        codigo_limpo = snippet.strip()
        
        if not codigo_limpo:
            continue
        
        contador_inicial += 1
        nome_arquivo_saida = f"{prefixo_arquivo}_{contador_inicial}.php"
        caminho_arquivo_saida = os.path.join(pasta_saida, nome_arquivo_saida)

        try:
            with open(caminho_arquivo_saida, 'w', encoding='utf-8') as f_out:
                f_out.write(codigo_limpo)
            contador_arquivos_adicionados += 1
        except Exception as e:
            print(f"Erro ao salvar o arquivo {nome_arquivo_saida}: {e}")
    
    print(f"Processamento de '{arquivo_path}' concluído. {contador_arquivos_adicionados} novos arquivos foram adicionados.")

def adicionar_novos_dados():
    """Função principal que orquestra a adição de novos dados."""
    print("--- Iniciando Adição de Novos Dados ao Dataset ---")
    
    processar_novo_arquivo(
        arquivo_path=ARQUIVO_VULNERAVEIS_NOVO,
        pasta_saida=PASTA_SAIDA_VULNERAVEIS,
        prefixo_arquivo="vulneravel"
    )
    
    processar_novo_arquivo(
        arquivo_path=ARQUIVO_SEGUROS_NOVO,
        pasta_saida=PASTA_SAIDA_SEGUROS,
        prefixo_arquivo="seguro"
    )

    print("\n--- Adição de Dados Concluída ---")
    print("As pastas em 'dados_treinamento/' foram atualizadas com os novos exemplos.")
    print("\nLembre-se de seguir os próximos passos para que a IA aprenda com eles!")

if __name__ == "__main__":
    adicionar_novos_dados()