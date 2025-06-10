import os
import re

# --- CONFIGURAÇÕES ---
ARQUIVO_INPUT = "dataset_vulneravel.txt"
PASTA_SAIDA = "dados_treinamento/vulneraveis"
PREFIXO_ARQUIVO = "vulneravel"
# ---------------------

def organizar_dataset():
    """
    Lê um arquivo .txt, extrai todos os blocos de código PHP completos
    e os salva como arquivos individuais.
    """
    print(f"Iniciando o processamento de: '{ARQUIVO_INPUT}'...")

    # 1. Verifica se o arquivo de entrada existe
    if not os.path.exists(ARQUIVO_INPUT):
        print(f"\nERRO: Arquivo '{ARQUIVO_INPUT}' não encontrado!")
        return

    # 2. Cria a pasta de saída, se não existir
    os.makedirs(PASTA_SAIDA, exist_ok=True)
    print(f"Arquivos serão salvos em: '{PASTA_SAIDA}/'")

    # 3. Lê todo o conteúdo do arquivo
    with open(ARQUIVO_INPUT, 'r', encoding='utf-8', errors='ignore') as f:
        conteudo = f.read()

    # 4. Usa Regex para encontrar todos os blocos que começam com <?php e terminam com ?>
    # re.DOTALL é crucial para que o '.' também capture quebras de linha
    pattern = re.compile(r"<\?php.*?\?>", re.DOTALL)
    snippets = pattern.findall(conteudo)

    if not snippets:
        print("\nAVISO: Nenhum bloco de código no formato '<?php ... ?>' foi encontrado.")
        return

    # 5. Itera sobre os snippets encontrados e os salva
    for i, codigo_bloco in enumerate(snippets):
        codigo_limpo = codigo_bloco.strip()
        nome_arquivo = f"{PREFIXO_ARQUIVO}_{i + 1}.php"
        caminho_completo = os.path.join(PASTA_SAIDA, nome_arquivo)

        try:
            with open(caminho_completo, 'w', encoding='utf-8') as f_out:
                f_out.write(codigo_limpo)
        except Exception as e:
            print(f"ERRO ao salvar o arquivo {nome_arquivo}: {e}")

    # 6. Relatório final
    print(f"\n--- Processo Concluído ---")
    print(f"SUCESSO! Foram criados {len(snippets)} arquivos na pasta '{PASTA_SAIDA}'.")

if __name__ == "__main__":
    organizar_dataset()