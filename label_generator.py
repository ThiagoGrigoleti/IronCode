# Arquivo: label_generator.py
# OBJETIVO: Usar seu analisador baseado em regras para gerar um dataset
# anotado para o nosso modelo de Deep Learning. Execute este script UMA VEZ.

import os
import json
from tqdm import tqdm
from extrator_contextual_original import AnalisadorContextual

# --- CONFIGURAÇÕES ---
PASTA_SEGUROS = "dados_treinamento/seguros"
PASTA_VULNERAVEIS = "dados_treinamento/vulneraveis"
ARQUIVO_SAIDA_ANOTACOES = "anotacoes.jsonl" # .jsonl é ótimo para grandes datasets
# ---------------------

def gerar_anotacoes():
    """
    Processa as pastas de códigos, usa o analisador de regras para extrair
    informações e salva em um arquivo de anotações.
    """
    print("Inicializando o analisador de regras para geração de labels...")
    # Instancia seu analisador original
    rule_analyzer = AnalisadorContextual()
    
    anotacoes_geradas = []

    def processar_pasta(pasta_path: str, is_vulnerable_label: int):
        print(f"\nProcessando pasta: {pasta_path}")
        if not os.path.isdir(pasta_path):
            print(f"AVISO: Pasta '{pasta_path}' não encontrada.")
            return

        for filename in tqdm(os.listdir(pasta_path), desc=f"Analisando {os.path.basename(pasta_path)}"):
            if not filename.endswith(".php"):
                continue
            
            file_path = os.path.join(pasta_path, filename)
            try:
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    code = f.read()
                
                if not code:
                    continue

                # Usa seu analisador para encontrar vulnerabilidades baseadas em regras
                rule_results = rule_analyzer.analisar(code)
                
                # Para o label de tipo, pegamos a categoria da primeira vulnerabilidade encontrada
                # Se não houver, o tipo é "Nenhuma".
                vulnerability_type = "Nenhuma"
                if rule_results:
                    vulnerability_type = rule_results[0]['categoria']

                # Guarda os spans (início, fim) em caracteres de cada vulnerabilidade encontrada
                # Isso é crucial para mapear para tokens mais tarde
                vulnerable_spans = []
                for vuln in rule_results:
                    # Precisamos do objeto 'match' que você tinha no seu extrator original.
                    # Vou assumir que você pode modificar seu extrator para guardar o 'match' completo.
                    # Se você não tem o 'match', precisaremos de outra estratégia.
                    # Assumindo que o `match` está disponível em `vuln['match']`.
                    if 'match' in vuln and hasattr(vuln['match'], 'start') and hasattr(vuln['match'], 'end'):
                         vulnerable_spans.append([vuln['match'].start(), vuln['match'].end()])


                anotacao = {
                    "code_path": file_path,
                    "is_vulnerable": is_vulnerable_label,
                    "vulnerability_type": vulnerability_type,
                    "vulnerable_spans": vulnerable_spans # Lista de [start, end] em caracteres
                }
                anotacoes_geradas.append(anotacao)

            except Exception as e:
                print(f"Erro ao processar o arquivo {file_path}: {e}")

    # Processa ambas as pastas
    processar_pasta(PASTA_SEGUROS, 0)
    processar_pasta(PASTA_VULNERAVEIS, 1)

    # Salva todas as anotações em um arquivo .jsonl
    print(f"\nSalvando {len(anotacoes_geradas)} anotações em '{ARQUIVO_SAIDA_ANOTACOES}'...")
    with open(ARQUIVO_SAIDA_ANOTACOES, 'w', encoding='utf-8') as f_out:
        for anotacao in anotacoes_geradas:
            f_out.write(json.dumps(anotacao) + '\n')
    
    print("Geração de anotações concluída com sucesso!")


if __name__ == "__main__":
    # NOTA IMPORTANTE: Para que `vulnerable_spans` funcione, seu `_analisar_contexto`
    # no `extrator_contextual_original.py` precisa guardar o objeto `match`
    # Ex: contexto['match'] = match
    gerar_anotacoes()