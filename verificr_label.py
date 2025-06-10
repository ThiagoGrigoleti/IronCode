import sys
import os

# Adiciona o diretório do projeto ao path para encontrar o pacote
# Esta parte pode precisar de ajuste dependendo de como você executa,
# mas para 'python verificar_label.py ...' da raiz, deve funcionar.
sys.path.append(os.path.abspath(os.path.dirname(__file__)))

from php_vulnerability_detector.data_preprocessing.context_extractor import AnalisadorContextual

def verificar_arquivo_unico(caminho_arquivo):
    """
    Usa o AnalisadorContextual para verificar um único arquivo e relatar o que ele encontra.
    """
    if not os.path.exists(caminho_arquivo):
        print(f"ERRO: Arquivo não encontrado em '{caminho_arquivo}'")
        return

    print(f"--- Verificando com o Analisador de Regras ('context_extractor.py') ---")
    print(f"Arquivo: {caminho_arquivo}\n")

    try:
        with open(caminho_arquivo, 'r', encoding='utf-8', errors='ignore') as f:
            code = f.read()

        analisador_regras = AnalisadorContextual()
        resultados = analisador_regras.analisar(code)

        if not resultados:
            print("RESULTADO: O analisador de regras NÃO encontrou nenhuma vulnerabilidade neste arquivo.")
        else:
            print(f"RESULTADO: O analisador de regras ENCONTROU {len(resultados)} vulnerabilidade(s):")
            for i, vuln in enumerate(resultados, 1):
                print(f"\n--- Vulnerabilidade #{i} ---")
                print(f"  - Categoria: {vuln.get('categoria')}")
                print(f"  - Linha: {vuln.get('linha')}")
                print(f"  - Trecho Encontrado: {vuln.get('funcao', '').strip()}")

    except Exception as e:
        print(f"Ocorreu um erro durante a análise: {e}")

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("Uso: python verificar_label.py <caminho_para_o_arquivo_php>")
    else:
        caminho_do_arquivo = sys.argv[1]
        verificar_arquivo_unico(caminho_do_arquivo)