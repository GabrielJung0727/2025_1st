import pandas as pd
import matplotlib.pyplot as plt
import seaborn as sns

file_path = '/Users/gabriel/Documents/school/데이터관리론 (금-2)/25.03.07 1주차/Expanded_Fashion_Data (1).xlsx'
df = pd.read_excel(file_path)

print("데이터 크기:", df.shape)
print("컬럼명:", df.columns.tolist())
print(df.head())

# 기술 통계 및 결측치 확인 (숫자형 데이터)
print("\n기술 통계:")
print(df.describe())
print("\n결측치 개수:")
print(df.isnull().sum())

# 범주형 변수 분석 (예시: 'Category' 컬럼 존재 시)
if 'Category' in df.columns:
    cat_counts = df['Category'].value_counts()
    print("\n카테고리별 데이터 개수:")
    print(cat_counts)
    plt.figure()
    cat_counts.plot(kind='bar')
    plt.title("카테고리별 데이터 분포")
    plt.xlabel("Category")
    plt.ylabel("Count")
    plt.show()

# 숫자형 변수 분포 (예시: 'Price' 컬럼 존재 시)
if 'Price' in df.columns:
    plt.figure()
    plt.hist(df['Price'].dropna(), bins=30)
    plt.title("Price 분포")
    plt.xlabel("Price")
    plt.ylabel("빈도")
    plt.show()

# 상관관계 히트맵 (숫자형 변수)
num_cols = df.select_dtypes(include=['number']).columns.tolist()
if len(num_cols) > 1:
    corr = df[num_cols].corr()
    plt.figure()
    sns.heatmap(corr, annot=True, cmap='viridis')
    plt.title("숫자형 변수 상관관계")
    plt.show()