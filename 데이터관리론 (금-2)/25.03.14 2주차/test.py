import pandas as pd
import numpy as np
import matplotlib.pyplot as plt

file_path = '/Users/gabriel/Documents/school/데이터관리론 (금-2)/25.03.07 1주차/Expanded_Fashion_Data (1).xlsx'
df = pd.read_excel(file_path)

print("데이터 크기:", df.shape)
print("컬럼명:")
print(df.columns)
print("\n데이터 샘플:")
print(df.head())

# 기술 통계 확인 (숫자형 데이터에 한함)
print("\n기술 통계:")
print(df.describe())

# 결측치 확인
print("\n결측치 개수:")
print(df.isnull().sum())

# 숫자형 변수 분석
num_cols = df.select_dtypes(include=[np.number]).columns.tolist()
print("\n숫자형 컬럼:", num_cols)

# 숫자형 변수의 분포 (히스토그램)
for col in num_cols:
    plt.figure()
    plt.hist(df[col].dropna(), bins=30)
    plt.title(f'{col} 분포')
    plt.xlabel(col)
    plt.ylabel("빈도")
    plt.show()

# 숫자형 데이터 간 상관관계 히트맵 (matplotlib 사용)
if len(num_cols) > 1:
    corr = df[num_cols].corr()
    plt.figure()
    plt.imshow(corr, cmap='viridis', interpolation='none')
    plt.colorbar()
    plt.xticks(range(len(corr)), corr.columns, rotation=90)
    plt.yticks(range(len(corr)), corr.columns)
    plt.title("상관관계 히트맵")
    plt.show()

# 범주형 변수 분석 (예시: 'Category' 컬럼이 존재하는 경우)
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