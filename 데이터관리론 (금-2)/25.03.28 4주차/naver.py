import time
import pandas as pd
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from wordcloud import WordCloud
import matplotlib.pyplot as plt
from transformers import pipeline

# 긍정/부정 키워드 (예시)
positive_keywords = ["좋다", "최고", "만족", "훌륭"]
negative_keywords = ["별로", "실망", "나쁘다", "실패"]

def classify_sentiment_keywords(review):
    """리뷰 텍스트에 포함된 긍정/부정 키워드 수로 간단 감성 분류 수행"""
    pos_count = sum(1 for word in positive_keywords if word in review)
    neg_count = sum(1 for word in negative_keywords if word in review)
    if pos_count > neg_count:
        return "Positive"
    elif neg_count > pos_count:
        return "Negative"
    else:
        return "Neutral"

def transformer_sentiment(review, classifier):
    """
    Hugging Face Transformer를 사용한 감성 분석.
    'nlptown/bert-base-multilingual-uncased-sentiment' 모델은 리뷰를
    '1 star', '2 stars', ... 형태의 레이블로 반환하며,
    1-2: Negative, 3: Neutral, 4-5: Positive로 분류함.
    """
    result = classifier(review)[0]
    label = result['label']
    try:
        star = int(label[0])
    except:
        star = 3
    if star <= 2:
        return "Negative"
    elif star == 3:
        return "Neutral"
    else:
        return "Positive"

def get_top_product_urls(listing_url):
    """
    쿠팡 카테고리 또는 검색 결과 페이지에서 상품별 리뷰 수를 추출하여,
    리뷰 수 기준 상위 3개 상품의 URL을 반환합니다.
    
    **주의:** CSS 선택자 "div.search-product", "a", "span.review-count" 등은 실제 페이지 구조에 맞게 수정해야 합니다.
    """
    chrome_options = Options()
    chrome_options.add_argument("--headless")
    driver = webdriver.Chrome(options=chrome_options)
    
    driver.get(listing_url)
    time.sleep(2)  # 페이지 로딩 대기
    
    products = []
    # 예시: 상품 영역의 선택자 (실제 쿠팡 페이지의 HTML 구조에 따라 변경 필요)
    product_elements = driver.find_elements(By.CSS_SELECTOR, "div.search-product")
    for element in product_elements:
        try:
            url = element.find_element(By.CSS_SELECTOR, "a").get_attribute("href")
        except Exception as e:
            url = ""
        try:
            # 예시: 리뷰 수가 "(123)" 형태로 제공될 경우
            review_text = element.find_element(By.CSS_SELECTOR, "span.review-count").text.strip()
            review_count = int(review_text.strip("()").replace(",", ""))
        except Exception as e:
            review_count = 0
        if url:
            products.append({"url": url, "review_count": review_count})
    
    driver.quit()
    # 리뷰 수 기준 내림차순 정렬 후 상위 3개 상품 URL 추출
    top_products = sorted(products, key=lambda x: x["review_count"], reverse=True)[:3]
    return [p["url"] for p in top_products]

def crawl_coupang_reviews(product_url):
    """
    쿠팡 상품 페이지에서 상품명, 평점, 리뷰 내용을 크롤링
    (CSS 선택자는 실제 페이지에 맞게 수정 필요)
    """
    chrome_options = Options()
    chrome_options.add_argument("--headless")  # 백그라운드 실행
    driver = webdriver.Chrome(options=chrome_options)
    
    driver.get(product_url)
    time.sleep(2)  # 페이지 로딩 대기

    try:
        # 예시: 상품명 크롤링 (실제 선택자에 맞게 수정) using WebDriverWait
        product_name = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.CSS_SELECTOR, "h2.prod-name"))
        ).text.strip()
    except Exception as e:
        print("상품명 크롤링 오류:", e)
        product_name = "Unknown"
    
    reviews = []
    # 예시: 리뷰 리스트 영역 (실제 선택자에 맞게 수정)
    review_elements = driver.find_elements(By.CSS_SELECTOR, "div.review")
    for element in review_elements:
        try:
            rating = element.find_element(By.CSS_SELECTOR, "span.rating").text.strip()
        except:
            rating = ""
        try:
            review_text = element.find_element(By.CSS_SELECTOR, "p.review-content").text.strip()
        except:
            review_text = ""
        reviews.append({"product": product_name, "rating": rating, "review": review_text})
    
    driver.quit()
    return pd.DataFrame(reviews, columns=["product", "rating", "review"])

def generate_wordcloud(text, title="Word Cloud"):
    """워드클라우드 시각화 함수 (Mac의 AppleGothic 폰트를 사용)"""
    font_path = '/System/Library/Fonts/AppleGothic.ttf'
    wc = WordCloud(font_path=font_path, width=800, height=400, background_color='white').generate(text)
    plt.figure(figsize=(10, 5))
    plt.imshow(wc, interpolation="bilinear")
    plt.axis("off")
    plt.title(title)
    plt.show()

def main():
    # Hugging Face Transformer sentiment classifier 초기화
    transformer_classifier = pipeline("sentiment-analysis", model="nlptown/bert-base-multilingual-uncased-sentiment")
    
    # 쿠팡 카테고리 페이지 URL (실제 URL로 수정 필요)
    listing_url = "https://www.coupang.com/np/categories/123456?listSize=60"
    product_urls = get_top_product_urls(listing_url)
    
    if not product_urls:
        print("상위 상품 URL을 추출하지 못했습니다. CSS 선택자 또는 페이지 구조를 확인하세요.")
        return
    
    print("자동 추출된 상품 URL 리스트:", product_urls)
    
    all_reviews = pd.DataFrame()
    for url in product_urls:
        df = crawl_coupang_reviews(url)
        all_reviews = pd.concat([all_reviews, df], ignore_index=True)
    
    if all_reviews.empty or "review" not in all_reviews.columns:
        print("리뷰 데이터가 수집되지 않았습니다. CSS 선택자 또는 페이지 구조를 확인하세요.")
        return
    
    # 키워드 기반 감성 분석 수행
    all_reviews["keyword_sentiment"] = all_reviews["review"].apply(classify_sentiment_keywords)
    
    # Transformer 기반 감성 분석 수행 (리뷰가 비어 있으면 Neutral 처리)
    def safe_transformer(review):
        if not review.strip():
            return "Neutral"
        try:
            return transformer_sentiment(review, transformer_classifier)
        except Exception as e:
            print("Transformer 감성 분석 오류:", e)
            return "Neutral"
            
    all_reviews["transformer_sentiment"] = all_reviews["review"].apply(safe_transformer)
    
    print("수집된 리뷰 데이터:")
    print(all_reviews.head())
    
    # 긍정, 부정 리뷰 텍스트 합치기 (키워드 기반)
    positive_text_kw = " ".join(all_reviews[all_reviews["keyword_sentiment"] == "Positive"]["review"].tolist())
    negative_text_kw = " ".join(all_reviews[all_reviews["keyword_sentiment"] == "Negative"]["review"].tolist())
    
    if positive_text_kw:
        generate_wordcloud(positive_text_kw, title="Positive Reviews Word Cloud (Keyword)")
    if negative_text_kw:
        generate_wordcloud(negative_text_kw, title="Negative Reviews Word Cloud (Keyword)")
        
    # 긍정, 부정 리뷰 텍스트 합치기 (Transformer 기반)
    positive_text_tf = " ".join(all_reviews[all_reviews["transformer_sentiment"] == "Positive"]["review"].tolist())
    negative_text_tf = " ".join(all_reviews[all_reviews["transformer_sentiment"] == "Negative"]["review"].tolist())
    
    if positive_text_tf:
        generate_wordcloud(positive_text_tf, title="Positive Reviews Word Cloud (Transformer)")
    if negative_text_tf:
        generate_wordcloud(negative_text_tf, title="Negative Reviews Word Cloud (Transformer)")

if __name__ == "__main__":
    main()