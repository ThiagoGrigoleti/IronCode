import os
import re

# --- CONFIGURAÇÕES ---
# Nome do seu arquivo de entrada com os códigos seguros
ARQUIVO_INPUT = "dataset_seguro.txt"

# Pasta de saída onde os arquivos .php serão salvos
PASTA_SAIDA = "dados_treinamento/seguros"
# ---------------------

def extrair_codigos_seguros():
    """
    Lê o arquivo de dataset seguro, extrai cada exemplo numerado
    e o salva como um arquivo .php individual.
    """
    print(f"Iniciando o processamento do arquivo de códigos seguros: '{ARQUIVO_INPUT}'")

    # 1. Verificar se o arquivo de entrada existe
    if not os.path.exists(ARQUIVO_INPUT):
        print(f"\nERRO: Arquivo '{ARQUIVO_INPUT}' não encontrado!")
        print("Por favor, verifique se o arquivo está na mesma pasta que este script e se o nome está correto.")
        return

    # 2. Criar a pasta de saída, se ela não existir
    os.makedirs(PASTA_SAIDA, exist_ok=True)
    print(f"Os arquivos serão salvos em: '{PASTA_SAIDA}/'")

    # 3. Ler todo o conteúdo do arquivo
    with open(ARQUIVO_INPUT, 'r', encoding='utf-8', errors='ignore') as f:
        conteudo_completo = f.read()

    # 4. Usar Regex para separar o conteúdo pelos comentários numerados
    # O padrão `(?=//\s*\d+\.\s+)` separa o texto ANTES de cada ocorrência de
    # um comentário como "// 1. ", "// 2. ", etc., mantendo o comentário no snippet.
    pattern = re.compile(r"(?=//\s*\d+\.\s+)")
    snippets_brutos = pattern.split(conteudo_completo)

    contador_arquivos_criados = 0
    print(f"Analisando conteúdo para extrair snippets de código...")

    # 5. Iterar sobre os snippets encontrados e salvá-los
    for snippet_bruto in snippets_brutos:
        codigo_limpo = snippet_bruto.strip()

        # Ignorar snippets vazios ou o que vier antes do primeiro comentário (como '<?php')
        if not codigo_limpo or not codigo_limpo.startswith("//"):
            continue

        contador_arquivos_criados += 1
        nome_arquivo = f"seguro_{contador_arquivos_criados}.php"
        caminho_completo = os.path.join(PASTA_SAIDA, nome_arquivo)

        # Envolve o snippet com as tags do PHP para garantir que seja um arquivo válido
        conteudo_final_php = "<?php\n\n" + codigo_limpo + "\n"

        try:
            with open(caminho_completo, 'w', encoding='utf-8') as f_out:
                f_out.write(conteudo_final_php)
        except Exception as e:
            print(f"ERRO ao tentar salvar o arquivo {nome_arquivo}: {e}")

    # 6. Relatório final
    print("\n--- Processo Concluído ---")
    if contador_arquivos_criados > 0:
        print(f"SUCESSO! Foram criados {contador_arquivos_criados} arquivos de código seguro na pasta '{PASTA_SAIDA}'.")
        print("\nA pasta de dados seguros está pronta para a próxima etapa.")
    else:
        print("AVISO: Nenhum snippet de código foi extraído.")
        print("Por favor, verifique se o conteúdo de '{ARQUIVO_INPUT}' corresponde ao formato esperado (comentários numerados como '// 1. ...').")


if __name__ == "__main__":
    extrair_codigos_seguros()