import re
import numpy as np

def extrair_caracteristicas(codigo_php):
    palavras_chave_perigosas = ["eval", "exec", "shell_exec", "passthru", "system", "proc_open", "popen", "pcntl_exec", "assert", "create_function", "call_user_func", "call_user_func_array"]
    metodos_requisicao = ["$_GET", "$_POST", "$_REQUEST", "$_COOKIE", "$_FILES", "$_SERVER", "$_SESSION"]
    funcoes_seguranca = ["htmlspecialchars", "htmlentities", "filter_input", "filter_var", "mysqli_real_escape_string", "password_hash", "password_verify", "prepared statements"]
    padroes_vulnerabilidades = {
        "sql_injection": r"\$_(GET|POST|REQUEST|COOKIE|SESSION)\[.*\]",
        "xss": r"echo\s*\$_(GET|POST|REQUEST|COOKIE)\[.*\]",
        "file_inclusion": r"(include|require|include_once|require_once)\s*\(.*\$_(GET|POST|REQUEST)\[.*\].*\)",
        "command_injection": r"(system|exec|shell_exec|passthru|popen|proc_open)\(.*\$_(GET|POST|REQUEST)\[.*\].*\)",
        "deserializacao_insegura": r"unserialize\s*\(.*\$_(GET|POST|REQUEST)\[.*\].*\)",
        "upload_inseguro": r"move_uploaded_file\s*\(.*\$_(FILES)\[.*\].*\)",
        "csrf_potencial": r"(\$_(GET|POST|REQUEST)\[.*\].*=.*\$_(GET|POST|REQUEST)\[.*\])"
    }
    
    qtd_palavras_chave = sum(codigo_php.count(func) for func in palavras_chave_perigosas)
    qtd_metodos_requisicao = sum(codigo_php.count(metodo) for metodo in metodos_requisicao)
    qtd_funcoes_seguranca = sum(codigo_php.count(func) for func in funcoes_seguranca)
    
    ocorrencias_vulnerabilidades = {chave: len(re.findall(padrao, codigo_php)) for chave, padrao in padroes_vulnerabilidades.items()}
    
    media_tamanho_linha = np.mean([len(linha) for linha in codigo_php.split("\n") if linha.strip()])
    
    qtd_comentarios = len(re.findall(r"//|/\*|\*/|#", codigo_php))
    
    qtd_aberturas_tags_php = codigo_php.count("<?php")
    
    qtd_variaveis = len(re.findall(r"\$\w+", codigo_php))
    
    caracteristicas = [
        qtd_palavras_chave,
        qtd_metodos_requisicao,
        qtd_funcoes_seguranca,
        ocorrencias_vulnerabilidades["sql_injection"],
        ocorrencias_vulnerabilidades["xss"],
        ocorrencias_vulnerabilidades["file_inclusion"],
        ocorrencias_vulnerabilidades["command_injection"],
        ocorrencias_vulnerabilidades["deserializacao_insegura"],
        ocorrencias_vulnerabilidades["upload_inseguro"],
        ocorrencias_vulnerabilidades["csrf_potencial"],
        media_tamanho_linha,
        qtd_comentarios,
        qtd_aberturas_tags_php,
        qtd_variaveis
    ]
    
    return np.array(caracteristicas)