import os
import re
import requests
import time
from bs4 import BeautifulSoup
from selenium import webdriver
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

# Configurações
caminho_chromedriver = r'C:\Users\FLAVIO\Desktop\Felipe pastas\Programacao\ChromeDriver\chromedriver-win64\chromedriver.exe'
path_arquivo_codigos = r'C:\Projeto vs faculdade\TerceiroSemestre\ProjetoExtensao\IronCode\phpVulneravel\codigos.txt'
path_arquivo_links = r'C:\Projeto vs faculdade\TerceiroSemestre\ProjetoExtensao\IronCode\phpVulneravel\links_visitados.txt'
url_especifica = 'https://owasp.org/www-community/vulnerabilities/PHP_Object_Injection'

# Garante que o diretório existe
os.makedirs(os.path.dirname(path_arquivo_codigos), exist_ok=True)

# Carrega links já visitados
if os.path.exists(path_arquivo_links):
    with open(path_arquivo_links, 'r', encoding='utf-8') as f:
        links_visitados = set(f.read().splitlines())
else:
    links_visitados = set()

# Configurações do Chrome
options = Options()
options.add_argument('--disable-gpu')
options.add_argument('--start-maximized')

# Inicializa o navegador
service = Service(caminho_chromedriver)
driver = webdriver.Chrome(service=service, options=options)
wait = WebDriverWait(driver, 15)

def salvar_codigo_no_arquivo(codigo, contador, link):
    with open(path_arquivo_codigos, 'a', encoding='utf-8') as file:
        file.write(f'// {contador} -\n{codigo}\n\n')

def salvar_link_visitado(link):
    with open(path_arquivo_links, 'a', encoding='utf-8') as f:
        f.write(link + '\n')

def processar_pagina_selenium(url, contador):
    if url in links_visitados:
        print(f"⏭️ Link já visitado: {url}")
        return contador
    try:
        print(f"\n>>> [Selenium] Acessando: {url}")
        driver.get(url)
        wait.until(EC.presence_of_element_located((By.TAG_NAME, 'body')))
        time.sleep(1)
        
        soup = BeautifulSoup(driver.page_source, 'html.parser')
        contador = extrair_e_salvar_codigos(soup, contador, url)
        salvar_link_visitado(url)
        links_visitados.add(url)
        return contador
        
    except Exception as e:
        print(f"Erro ao processar {url}: {e}")
        return contador

def processar_pagina_requests(url, contador):
    if url in links_visitados:
        print(f"⏭️ Link já visitado: {url}")
        return contador
    try:
        print(f"\n>>> [Requests] Acessando: {url}")
        response = requests.get(url)
        response.raise_for_status()
        
        soup = BeautifulSoup(response.content, 'html.parser')
        contador = extrair_e_salvar_codigos(soup, contador, url)
        salvar_link_visitado(url)
        links_visitados.add(url)
        return contador
        
    except Exception as e:
        print(f"Erro ao processar {url}: {e}")
        return contador

def extrair_e_salvar_codigos(soup, contador, url):
    blocos_codigo = soup.find_all('code')
    if blocos_codigo:
        encontrou = False
        for code in blocos_codigo:
            texto = code.get_text(strip=False)
            texto_sem_formatacao = re.sub(r'[^a-zA-Z]', '', texto)  # remove tudo que não for letra
            if len(texto_sem_formatacao) >= 10:
                salvar_codigo_no_arquivo(texto, contador, url)
                print(f"✅ Código {contador} salvo.")
                contador += 1
                encontrou = True
        if not encontrou:
            print("ℹ️ Blocos <code> encontrados, mas nenhum com 10 ou mais letras.")
    else:
        print("❌ Nenhum bloco <code> encontrado.")
    return contador

# Parte 1: Coleta de links com paginação
contador = 1
try:
    busca_url = 'https://owasp.org/search/?searchString=php'
    driver.get(busca_url)
    print(f"Acessando: {busca_url}")
    wait.until(EC.presence_of_element_located((By.CSS_SELECTOR, '.gsc-webResult.gsc-result')))
    
    pagina = 1
    while True:
        print(f"\n📄 Página {pagina}")

        # Coleta links da página atual
        elementos = driver.find_elements(By.CSS_SELECTOR, 'a.gs-title')
        links = [el.get_attribute('href') for el in elementos if el.get_attribute('href')]
        print(f"🔗 {len(links)} links encontrados.")

        for link in links:
            contador = processar_pagina_selenium(link, contador)

        # Tenta encontrar a div da próxima página
        try:
            # Verifica se existe a próxima página
            proxima_pagina = driver.find_elements(By.XPATH, f"//div[@class='gsc-cursor-page' and text()='{pagina + 1}']")
            
            if proxima_pagina:
                proxima_div = proxima_pagina[0]
                driver.execute_script("arguments[0].click();", proxima_div)
                pagina += 1
                time.sleep(2)
            else:
                print("⛔ Nenhuma próxima página encontrada.")
                break

        except Exception as e:
            print(f"⛔ Erro ao tentar acessar a próxima página: {e}")
            break
            
except Exception as e:
    print(f"Erro durante busca paginada: {e}")
    driver.quit()
    exit()

# Parte 2: Processa URL específica
contador = processar_pagina_requests(url_especifica, contador)

# Finaliza
driver.quit()
print(f"\n✅ Finalizado! Total de {contador-1} códigos salvos em: {path_arquivo_codigos}")