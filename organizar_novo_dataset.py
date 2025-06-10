import os
import re

# --- CONFIGURAÇÕES ---
ARQUIVO_VULNERAVEIS_NOVO = "dataset_vulneravel_novo.txt"
ARQUIVO_SEGUROS_NOVO = "dataset_seguro_novo.txt"

PASTA_SAIDA_VULNERAVEIS = "dados_treinamento/vulneraveis"
PASTA_SAIDA_SEGUROS = "dados_treinamento/seguros"
# ---------------------

def processar_novo_arquivo(arquivo_path: str, pasta_saida: str, prefixo_arquivo: str):
    """
    Lê um arquivo .txt, separa os blocos de código pelas linhas em branco,
    e os salva como arquivos .php individuais, garantindo que todos tenham as tags PHP.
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

    # Separa o conteúdo por duas ou mais quebras de linha
    snippets = re.split(r'(?:\r?\n\s*){2,}', conteudo)
    
    contador_arquivos_adicionados = 0
    for snippet in snippets:
        codigo_limpo = snippet.strip()
        
        # --- LÓGICA DE VALIDAÇÃO E FORMATAÇÃO CORRIGIDA ---
        # Apenas processa se o trecho não estiver vazio
        if codigo_limpo:
            conteudo_final = codigo_limpo
            
            # Se o código não começar com a tag de abertura, nós a adicionamos
            if not codigo_limpo.startswith("<?php"):
                conteudo_final = "<?php\n" + conteudo_final

            # Se o código não terminar com a tag de fechamento, nós a adicionamos
            if not codigo_limpo.endswith("?>"):
                conteudo_final = conteudo_final + "\n?>"

            contador_inicial += 1
            nome_arquivo_saida = f"{prefixo_arquivo}_{contador_inicial}.php"
            caminho_arquivo_saida = os.path.join(pasta_saida, nome_arquivo_saida)

            try:
                with open(caminho_arquivo_saida, 'w', encoding='utf-8') as f_out:
                    f_out.write(conteudo_final)
                contador_arquivos_adicionados += 1
            except Exception as e:
                print(f"Erro ao salvar o arquivo {nome_arquivo_saida}: {e}")
    
    print(f"Processamento de '{arquivo_path}' concluído. {contador_arquivos_adicionados} novos arquivos foram adicionados.")

# O resto do script permanece o mesmo...
def adicionar_novos_dados():
    print("--- Iniciando Adição de Novos Dados ao Dataset ---")
    processar_novo_arquivo(ARQUIVO_VULNERAVEIS_NOVO, PASTA_SAIDA_VULNERAVEIS, "vulneravel")
    processar_novo_arquivo(ARQUIVO_SEGUROS_NOVO, PASTA_SAIDA_SEGUROS, "seguro")
    print("\n--- Adição de Dados Concluída ---")

if __name__ == "__main__":
    adicionar_novos_dados()