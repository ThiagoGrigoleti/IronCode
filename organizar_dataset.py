import os
import re

# --- CONFIGURAÇÕES ---
# Verifique se os nomes dos seus arquivos .txt correspondem a estes.
# Se forem diferentes, apenas altere os nomes aqui.
ARQUIVO_VULNERAVEIS = "dataset_vulneravel.txt"
ARQUIVO_SEGUROS = "dataset_seguro.txt"

# Pastas de saída que serão criadas
PASTA_SAIDA_VULNERAVEIS = "dados_treinamento/vulneraveis"
PASTA_SAIDA_SEGUROS = "dados_treinamento/seguros"
# ---------------------

def processar_arquivo_dataset(arquivo_path: str, pasta_saida: str, prefixo_arquivo: str):
    """
    Lê um arquivo .txt, extrai todos os blocos de código PHP e os salva
    em arquivos individuais na pasta de saída especificada.
    """
    print(f"\nProcessando o arquivo: '{arquivo_path}'...")

    if not os.path.exists(arquivo_path):
        print(f"AVISO: Arquivo '{arquivo_path}' não encontrado. Pulando esta etapa.")
        return 0

    # Regex para encontrar todo o texto entre ```php e ```
    # re.DOTALL faz com que o '.' também corresponda a quebras de linha.
    pattern = re.compile(r"```php(.*?)```", re.DOTALL)

    with open(arquivo_path, 'r', encoding='utf-8', errors='ignore') as f:
        conteudo = f.read()

    # Encontra todos os trechos de código que correspondem ao padrão
    codigos_encontrados = pattern.findall(conteudo)

    if not codigos_encontrados:
        print(f"AVISO: Nenhum bloco de código no formato ```php ... ``` foi encontrado em {arquivo_path}.")
        return 0

    # Cria a pasta de saída se ela não existir
    os.makedirs(pasta_saida, exist_ok=True)

    contador_arquivos_criados = 0
    for i, codigo_bruto in enumerate(codigos_encontrados):
        # Limpa espaços em branco ou quebras de linha extras no início/fim do snippet
        codigo_limpo = codigo_bruto.strip()
        
        if not codigo_limpo:
            continue

        # Cria um nome de arquivo único
        nome_arquivo_saida = f"{prefixo_arquivo}_{i + 1}.php"
        caminho_arquivo_saida = os.path.join(pasta_saida, nome_arquivo_saida)

        try:
            with open(caminho_arquivo_saida, 'w', encoding='utf-8') as f_out:
                f_out.write(codigo_limpo)
            contador_arquivos_criados += 1
        except Exception as e:
            print(f"Erro ao salvar o arquivo {nome_arquivo_saida}: {e}")
    
    print(f"Processamento de '{arquivo_path}' concluído. {contador_arquivos_criados} arquivos foram criados.")
    return contador_arquivos_criados

def organizar_dataset_principal():
    """Função principal que orquestra todo o processo."""
    print("Iniciando a organização do dataset a partir dos arquivos .txt...")
    
    # Processa o arquivo de códigos vulneráveis
    total_vulneraveis = processar_arquivo_dataset(
        arquivo_path=ARQUIVO_VULNERAVEIS,
        pasta_saida=PASTA_SAIDA_VULNERAVEIS,
        prefixo_arquivo="vulneravel"
    )

    # Processa o arquivo de códigos seguros
    total_seguros = processar_arquivo_dataset(
        arquivo_path=ARQUIVO_SEGUROS,
        pasta_saida=PASTA_SAIDA_SEGUROS,
        prefixo_arquivo="seguro"
    )

    print("\n--- Processo de Organização Concluído ---")
    print(f"Total de arquivos seguros criados: {total_seguros}")
    print(f"Total de arquivos vulneráveis criados: {total_vulneraveis}")
    
    if total_seguros > 0 or total_vulneraveis > 0:
        print("\nPróximo Passo: Agora você pode executar o script 'label_generator.py' para criar o arquivo de anotações.")
    else:
        print("\nNenhum arquivo foi criado. Verifique os nomes e o conteúdo dos seus arquivos .txt.")

if __name__ == "__main__":
    organizar_dataset_principal()