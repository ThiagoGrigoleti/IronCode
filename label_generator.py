# Arquivo: label_generator.py (Versão Corrigida)
# OBJETIVO: Criar o arquivo de anotações (labels) para o treinamento da IA,
# analisando os arquivos .php individuais que foram previamente organizados.

import os
import json
from tqdm import tqdm

# --- IMPORTAÇÃO CORRIGIDA ---
# Importa a classe AnalisadorContextual do local correto, conforme sua estrutura de arquivos.
try:
    from php_vulnerability_detector.data_preprocessing.context_extractor import AnalisadorContextual
except ImportError:
    print("ERRO: Não foi possível encontrar a classe 'AnalisadorContextual' em")
    print("'php_vulnerability_detector/data_preprocessing/context_extractor.py'.")
    print("Por favor, garanta que o arquivo e a classe existam nesse caminho.")
    exit()
# ----------------------------

# --- CONFIGURAÇÕES ---
# Pastas que serão lidas (devem ter sido criadas pelo script organizador)
PASTA_SEGUROS = "dados_treinamento/seguros"
PASTA_VULNERAVEIS = "dados_treinamento/vulneraveis"
# Arquivo de saída que será gerado
ARQUIVO_SAIDA_ANOTACOES = "anotacoes.jsonl"
# ---------------------

def gerar_anotacoes():
    """
    Processa as pastas de códigos, usa o analisador de regras para extrair
    informações e salva tudo em um arquivo de anotações .jsonl.
    """
    print("--- Iniciando Geração de Labels para o Dataset de IA ---")
    
    # 1. Instanciar seu analisador baseado em regras
    try:
        rule_analyzer = AnalisadorContextual()
        print("Analisador contextual carregado com sucesso.")
    except Exception as e:
        print(f"ERRO: Falha ao inicializar a classe 'AnalisadorContextual' do seu extrator: {e}")
        return

    anotacoes_finais = []

    def processar_pasta(pasta_path: str, is_vulnerable_label: int):
        """Função auxiliar para processar uma pasta de códigos."""
        print(f"\nProcessando pasta: '{pasta_path}'")
        
        # 2. Verificar se a pasta de dados existe.
        if not os.path.isdir(pasta_path):
            print(f"AVISO: Pasta '{pasta_path}' não encontrada.")
            print("Você já executou o script 'organizar_dataset.py' ou 'processar_seguros.py'?")
            return

        arquivos_php = [f for f in os.listdir(pasta_path) if f.endswith(".php")]
        if not arquivos_php:
            print(f"AVISO: Nenhum arquivo .php encontrado em '{pasta_path}'.")
            return
            
        print(f"Encontrados {len(arquivos_php)} arquivos .php para analisar.")
        for filename in tqdm(arquivos_php, desc=f"Analisando {os.path.basename(pasta_path)}"):
            file_path = os.path.join(pasta_path, filename)
            try:
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    code = f.read()
                
                if not code:
                    continue

                # 3. Usar seu analisador para encontrar vulnerabilidades baseadas em regras
                rule_results = rule_analyzer.analisar(code)
                
                vulnerability_type = "Nenhuma"
                vulnerable_spans = []

                if rule_results:
                    vulnerability_type = rule_results[0].get('categoria', 'Desconhecida')
                    
                    for vuln in rule_results:
                        if 'match' in vuln and hasattr(vuln['match'], 'start') and hasattr(vuln['match'], 'end'):
                            vulnerable_spans.append([vuln['match'].start(), vuln['match'].end()])
                        else:
                            if 'missing_match_warned' not in globals():
                                print("\nAVISO IMPORTANTE: A chave 'match' não foi encontrada nos resultados do seu extrator.")
                                print("Para a localização da vulnerabilidade funcionar, o método 'analisar' do seu 'context_extractor.py'")
                                print("precisa retornar o objeto 'match' do regex no dicionário de contexto.")
                                print("Ex: `contexto['match'] = match`")
                                globals()['missing_match_warned'] = True


                # 4. Criar o objeto de anotação final para este arquivo
                anotacao = {
                    "code_path": file_path,
                    "is_vulnerable": is_vulnerable_label,
                    "vulnerability_type": vulnerability_type,
                    "vulnerable_spans": vulnerable_spans
                }
                anotacoes_finais.append(anotacao)

            except Exception as e:
                print(f"ERRO ao processar o arquivo {file_path}: {e}")

    # Processa ambas as pastas
    processar_pasta(PASTA_SEGUROS, 0)
    processar_pasta(PASTA_VULNERAVEIS, 1)

    if not anotacoes_finais:
        print("\nERRO FINAL: Nenhuma anotação foi gerada. Verifique os avisos acima.")
        return

    print(f"\nSalvando {len(anotacoes_finais)} anotações em '{ARQUIVO_SAIDA_ANOTACOES}'...")
    with open(ARQUIVO_SAIDA_ANOTACOES, 'w', encoding='utf-8') as f_out:
        for anotacao in anotacoes_finais:
            f_out.write(json.dumps(anotacao) + '\n')
    
    print("\n--- Geração de Labels Concluída com Sucesso ---")
    print("O arquivo 'anotacoes.jsonl' está pronto.")
    print("Próximo Passo: Executar o treinamento principal com 'python -m php_vulnerability_detector.main train'")

if __name__ == "__main__":
    gerar_anotacoes()