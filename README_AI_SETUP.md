# Signature Forgery AI (Siamese) Setup (Windows + XAMPP)

## 1) Install Python packages

Use the same Python you configured in `verify_signature.php`:

```bat
C:\Users\Administrator\AppData\Local\Programs\Python\Python39\python.exe -m pip install -r C:\xampp\htdocs\signature_forgery_system1\requirements.txt
```

## 2) Train the Siamese embedding model (one time)

This trains using your dataset in:
- `sign_data/train/<writer_id>/` (genuine)
- `sign_data/train/<writer_id>_forg/` (forged)

Run:

```bat
cd C:\xampp\htdocs\signature_forgery_system1
C:\Users\Administrator\AppData\Local\Programs\Python\Python39\python.exe model\train_siamese.py
```

After training, you should get:
- `model/signature_embedding.keras`

## 3) Verify in the Admin UI

- User uploads signatures (`upload_signature.php`)
- Admin opens `verify_signature.php`
- Click **Verify with AI Model**

### Notes
- Best results happen when each user has **reference genuine signatures** in the `reference_signatures` table.
- `verify_signature.php` will use:
  1) `reference_signatures` first
  2) otherwise previously admin-marked **Verified** signatures as references
  3) otherwise it falls back to global dataset comparison

