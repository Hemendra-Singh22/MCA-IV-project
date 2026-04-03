import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import classification_report # ADDED: For detailed metrics
import joblib
import os # ADDED: For file checking

print("Loading agricultural dataset...")

# ADDED: File existence check to prevent crash
if not os.path.exists('Crop_recommendation.csv'):
    print("ERROR: 'Crop_recommendation.csv' not found. Please ensure the dataset is in the same directory.")
    exit()

# Load the Kaggle dataset
df = pd.read_csv('Crop_recommendation.csv')

X = df[['N', 'P', 'K', 'temperature', 'humidity', 'ph', 'rainfall']]
y = df['label']

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

print("Training the Random Forest Algorithm...")
model = RandomForestClassifier(n_estimators=100, random_state=42)
model.fit(X_train, y_train)

accuracy = model.score(X_test, y_test)
print(f"Success! Model trained with {accuracy * 100:.2f}% accuracy.")

# ADDED: Detailed classification report and feature importance
print("\nGenerating detailed performance report...")
y_pred = model.predict(X_test)
print(classification_report(y_test, y_pred))

print("\nFeature Importances (What the AI prioritizes most):")
importances = model.feature_importances_
for feature, importance in zip(X.columns, importances):
    print(f"{feature.capitalize()}: {importance * 100:.2f}%")
print("-" * 40)

joblib.dump(model, 'crop_brain.pkl')
print("Model saved as 'crop_brain.pkl'")