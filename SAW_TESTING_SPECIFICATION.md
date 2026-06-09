# 🧪 SAW Feature - Complete Testing Specification

> **Purpose**: Ensure all SAW features work correctly before production deployment  
> **Date Created**: March 30, 2024  
> **Target**: 100% functionality coverage

---

## 🎯 Test Categories

### 1️⃣ Unit Tests (Controller Logic)
### 2️⃣ Integration Tests (Database + Logic)
### 3️⃣ Validation Tests (Input Handling)
### 4️⃣ UI/UX Tests (User Interface)
### 5️⃣ API Tests (JSON Endpoints)
### 6️⃣ Edge Cases & Error Scenarios

---

## 1️⃣ UNIT TESTS

### Test 1.1: SAW Value Calculation
```java
Test: determineStatus() function
Expected: nilai_dosis = dosis_standar / jumlah_input

Test Cases:
  1. dosis_standar = 100, jumlah_input = 50
     Expected: nilai_dosis = 2.0
     Result: _____ PASS ☐ FAIL ☐

  2. dosis_standar = 100, jumlah_input = 100
     Expected: nilai_dosis = 1.0
     Result: _____ PASS ☐ FAIL ☐

  3. dosis_standar = 100, jumlah_input = 200
     Expected: nilai_dosis = 0.5
     Result: _____ PASS ☐ FAIL ☐

  4. dosis_standar = 75.5, jumlah_input = 23.25
     Expected: nilai_dosis ≈ 3.25
     Result: _____ PASS ☐ FAIL ☐
```

### Test 1.2: Status Determination - "Kurang"
```
Test: Status should be "Kurang" when input < 80% of standard

Test Cases:
  1. dosis_standar = 100, jumlah_input = 79
     Lower bound = 80
     79 < 80 → Expected: "Kurang"
     Result: _____ PASS ☐ FAIL ☐

  2. dosis_standar = 100, jumlah_input = 50
     50 < 80 → Expected: "Kurang"
     Result: _____ PASS ☐ FAIL ☐

  3. dosis_standar = 100, jumlah_input = 1
     1 < 80 → Expected: "Kurang"
     Result: _____ PASS ☐ FAIL ☐
```

### Test 1.3: Status Determination - "Cukup"
```
Test: Status should be "Cukup" when 80% ≤ input ≤ 100%

Test Cases:
  1. dosis_standar = 100, jumlah_input = 80
     80 ≤ 80 ≤ 100 → Expected: "Cukup"
     Result: _____ PASS ☐ FAIL ☐

  2. dosis_standar = 100, jumlah_input = 90
     80 ≤ 90 ≤ 100 → Expected: "Cukup"
     Result: _____ PASS ☐ FAIL ☐

  3. dosis_standar = 100, jumlah_input = 100
     80 ≤ 100 ≤ 100 → Expected: "Cukup"
     Result: _____ PASS ☐ FAIL ☐

  4. dosis_standar = 100, jumlah_input = 99.99
     80 ≤ 99.99 ≤ 100 → Expected: "Cukup"
     Result: _____ PASS ☐ FAIL ☐
```

### Test 1.4: Status Determination - "Berlebih"
```
Test: Status should be "Berlebih" when input > 100% of standard

Test Cases:
  1. dosis_standar = 100, jumlah_input = 101
     101 > 100 → Expected: "Berlebih"
     Result: _____ PASS ☐ FAIL ☐

  2. dosis_standar = 100, jumlah_input = 150
     150 > 100 → Expected: "Berlebih"
     Result: _____ PASS ☐ FAIL ☐

  3. dosis_standar = 100, jumlah_input = 1000
     1000 > 100 → Expected: "Berlebih"
     Result: _____ PASS ☐ FAIL ☐
```

---

## 2️⃣ INTEGRATION TESTS

### Test 2.1: Database Migration
```
Test: Verify dosis column exists after migration

Commands:
  > php artisan migrate

Expected:
  ✓ No errors
  ✓ Column 'dosis' exists in pupuks table
  ✓ Type is DECIMAL(8,2)
  ✓ Nullable column
  ✓ Comment shows "Dosis standar dalam kg/ha"

Verification:
  > php artisan tinker
  > Schema::hasColumn('pupuks', 'dosis')
  Expected: true
  Result: _____ PASS ☐ FAIL ☐
```

### Test 2.2: Model Integration
```
Test: Verify Pupuk model can save dosis

Code:
  $pupuk = Pupuk::find(1);
  $pupuk->dosis = 100;
  $pupuk->save();

Expected:
  ✓ Save succeeds
  ✓ Value persisted in database
  ✓ Can retrieve with $pupuk->dosis

Verification:
  > $check = Pupuk::find(1);
  > $check->dosis
  Expected: 100
  Result: _____ PASS ☐ FAIL ☐
```

### Test 2.3: Full Calculation Flow
```
Test: Complete flow from input to result

Setup:
  1. Create test pupuk: Urea with dosis = 100
  2. Create test user with role 'user'
  3. Login as user

Execute:
  POST /saw/calculate
  Body: {
    "pupuk_id": 1,
    "jumlah_input": 85
  }

Expected Response:
  ✓ View returned
  ✓ Result array contains:
    - nama_pupuk: "Urea"
    - jumlah_input: 85
    - dosis_standar: 100
    - nilai_dosis: 1.1765
    - status: "Cukup"

Verification:
  $response->assertViewHas('result')
  $response->assertStatus(200)
  Result: _____ PASS ☐ FAIL ☐
```

---

## 3️⃣ VALIDATION TESTS

### Test 3.1: Validate Empty pupuk_id
```
Test: CalculateSAWRequest rejects empty pupuk_id

Input:
  {
    "pupuk_id": "",
    "jumlah_input": 50
  }

Expected:
  ✓ Validation fails
  ✓ Error: "Pupuk harus dipilih"
  ✓ Redirects back to form with errors

Result: _____ PASS ☐ FAIL ☐
```

### Test 3.2: Validate Non-existent pupuk_id
```
Test: CalculateSAWRequest rejects non-existent pupuk_id

Input:
  {
    "pupuk_id": 99999,
    "jumlah_input": 50
  }

Expected:
  ✓ Validation fails
  ✓ Error: "Pupuk tidak ditemukan"

Result: _____ PASS ☐ FAIL ☐
```

### Test 3.3: Validate Empty jumlah_input
```
Test: CalculateSAWRequest rejects empty jumlah_input

Input:
  {
    "pupuk_id": 1,
    "jumlah_input": ""
  }

Expected:
  ✓ Validation fails
  ✓ Error: "Jumlah input harus diisi"

Result: _____ PASS ☐ FAIL ☐
```

### Test 3.4: Validate Negative jumlah_input
```
Test: CalculateSAWRequest rejects negative input

Input:
  {
    "pupuk_id": 1,
    "jumlah_input": -50
  }

Expected:
  ✓ Validation fails
  ✓ Error: "Jumlah input harus lebih besar dari 0"

Result: _____ PASS ☐ FAIL ☐
```

### Test 3.5: Validate Zero jumlah_input
```
Test: CalculateSAWRequest rejects zero input

Input:
  {
    "pupuk_id": 1,
    "jumlah_input": 0
  }

Expected:
  ✓ Validation fails
  ✓ Error: "Jumlah input harus lebih besar dari 0"

Result: _____ PASS ☐ FAIL ☐
```

### Test 3.6: Validate Non-numeric jumlah_input
```
Test: CalculateSAWRequest rejects non-numeric input

Input:
  {
    "pupuk_id": 1,
    "jumlah_input": "abc"
  }

Expected:
  ✓ Validation fails
  ✓ Error: "Jumlah input harus berupa angka"

Result: _____ PASS ☐ FAIL ☐
```

### Test 3.7: Validate Valid Input
```
Test: CalculateSAWRequest accepts valid input

Input:
  {
    "pupuk_id": 1,
    "jumlah_input": 75.5
  }

Expected:
  ✓ Validation passes
  ✓ No errors
  ✓ Proceeds to calculate()

Result: _____ PASS ☐ FAIL ☐
```

---

## 4️⃣ UI/UX TESTS

### Test 4.1: Form Page Loads
```
Test: GET /saw/form displays form correctly

Execute:
  GET http://localhost:8000/saw/form
  (Must be logged in as 'user')

Expected:
  ✓ Status 200 OK
  ✓ Page title contains "Hitung SAW"
  ✓ Form contains:
    - Pupuk dropdown select
    - Jumlah input number field
    - Submit button
    - Info box with explanation
  ✓ Dropdown shows pupuk names with dosis
  ✓ No js/css errors in console

Result: _____ PASS ☐ FAIL ☐
```

### Test 4.2: Form Validation Display
```
Test: Form shows validation errors

Execute:
  1. Submit form with empty pupuk_id
  2. Submit form with empty jumlah_input
  3. Submit form with negative jumlah_input

Expected:
  ✓ Page refreshes
  ✓ Errors displayed in red
  ✓ Form data persists (old() helper)
  ✓ Error messages are clear and in Bahasa Indonesia

Result: _____ PASS ☐ FAIL ☐
```

### Test 4.3: Result Page Display
```
Test: Result page shows calculated data correctly

Execute:
  Submit valid form

Expected:
  ✓ Status 200 OK
  ✓ Page title: "Hasil Perhitungan SAW"
  ✓ Displays:
    - Nama pupuk
    - Jumlah input (kg)
    - Dosis standar (kg/ha)
    - Nilai dosis (SAW)
    - Status badge (colored)
  ✓ Alert shows recommendation
  ✓ "Hitung Lagi" button works
  ✓ "Kembali" button works

Result: _____ PASS ☐ FAIL ☐
```

### Test 4.4: Status Badge Colors
```
Test: Status badges show correct colors

Execute:
  Calculate for each status type

Expected:
  ✓ "Kurang" → Yellow badge (bg-warning)
  ✓ "Cukup" → Green badge (bg-success)
  ✓ "Berlebih" → Red badge (bg-danger)

Result: _____ PASS ☐ FAIL ☐
```

### Test 4.5: Responsive Design
```
Test: Design works on mobile/tablet/desktop

Testing Tools:
  Chrome DevTools - Responsive Design Mode

Execute:
  1. View form at 320px (mobile)
  2. View form at 768px (tablet)
  3. View form at 1920px (desktop)

Expected:
  ✓ All screens: No overflow
  ✓ All screens: Readable text
  ✓ Mobile: Input fields are touch-friendly
  ✓ Mobile: Buttons are clickable
  ✓ Dropdown functional on all sizes

Result: _____ PASS ☐ FAIL ☐
```

---

## 5️⃣ API TESTS

### Test 5.1: API - Get Pupuk List
```
Test: GET /api/saw/pupuks returns pupuk list

Execute:
  GET /api/saw/pupuks
  Header: Authorization: Bearer {token}

Expected Response:
  Status: 200
  Body:
  {
    "success": true,
    "message": "Daftar pupuk berhasil diambil",
    "data": [
      {
        "id": 1,
        "nama_pupuk": "Urea",
        "dosis": 100,
        "merek": "Brand A"
      }
    ]
  }

Result: _____ PASS ☐ FAIL ☐
```

### Test 5.2: API - Calculate SAW
```
Test: POST /api/saw/calculate returns JSON

Execute:
  POST /api/saw/calculate
  Header: Authorization: Bearer {token}
  Body:
  {
    "pupuk_id": 1,
    "jumlah_input": 85
  }

Expected Response:
  Status: 200
  Body:
  {
    "success": true,
    "message": "Perhitungan SAW berhasil",
    "data": {
      "id": "1",
      "nama_pupuk": "Urea",
      "jumlah_input": 85.0,
      "dosis_standar": 100.0,
      "dosis_unit": "kg/ha",
      "nilai_dosis": 1.1765,
      "status": "Cukup",
      "recommendation": "...",
      "calculated_at": "2024-03-30T10:00:00Z"
    }
  }

Result: _____ PASS ☐ FAIL ☐
```

### Test 5.3: API - Validation Error
```
Test: API returns error for invalid input

Execute:
  POST /api/saw/calculate
  Header: Authorization: Bearer {token}
  Body:
  {
    "pupuk_id": 1,
    "jumlah_input": -50
  }

Expected Response:
  Status: 422
  Body:
  {
    "success": false,
    "message": "Validation failed",
    "errors": {
      "jumlah_input": ["Harus > 0"]
    }
  }

Result: _____ PASS ☐ FAIL ☐
```

### Test 5.4: API - Authentication Required
```
Test: API rejects unauthenticated requests

Execute:
  POST /api/saw/calculate
  (No Authorization header)

Expected Response:
  Status: 401
  Body:
  {
    "message": "Unauthenticated"
  }

Result: _____ PASS ☐ FAIL ☐
```

---

## 6️⃣ EDGE CASES & ERROR SCENARIOS

### Test 6.1: Null dosis_standar
```
Test: Handle pupuk with null dosis

Setup:
  1. Create pupuk with dosis = NULL
  2. Try to calculate with this pupuk

Expected:
  ✓ Validation passes (pupuk_id exists)
  ✓ Error when accessing dosis
  ✓ User sees: "Dosis standar pupuk belum diatur"
  ✓ Graceful error handling

Result: _____ PASS ☐ FAIL ☐
```

### Test 6.2: Very Small Numbers
```
Test: Handle very small dosis/input values

Input:
  dosis_standar = 0.01
  jumlah_input = 0.01

Expected:
  ✓ Calculation works
  ✓ nilai_dosis = 0.01 / 0.01 = 1.0
  ✓ Status determined correctly

Result: _____ PASS ☐ FAIL ☐
```

### Test 6.3: Very Large Numbers
```
Test: Handle very large dosis/input values

Input:
  dosis_standar = 9999.99
  jumlah_input = 9999.99

Expected:
  ✓ Calculation works
  ✓ nilai_dosis = 1.0
  ✓ No overflow/precision errors

Result: _____ PASS ☐ FAIL ☐
```

### Test 6.4: Float Precision
```
Test: Correct rounding/precision

Input:
  dosis_standar = 100
  jumlah_input = 3

Expected:
  ✓ nilai_dosis = 33.3333... (rounded to 4 decimals)
  ✓ Display: 33.3333
  ✓ No floating point errors

Result: _____ PASS ☐ FAIL ☐
```

### Test 6.5: Permission Check
```
Test: User can only see own calculations

Setup:
  1. User A creates calculation
  2. User B tries to access User A's calculation

Expected:
  ✓ User B cannot access
  ✓ 403 Forbidden error
  ✓ Or calculation not shown

Result: _____ PASS ☐ FAIL ☐
```

### Test 6.6: CSRF Protection
```
Test: CSRF token is required

Execute:
  POST /saw/calculate (without CSRF token)

Expected:
  ✓ Request rejected
  ✓ 419 Page Expired
  ✓ Or redirect to login

Result: _____ PASS ☐ FAIL ☐
```

### Test 6.7: SQL Injection Prevention
```
Test: Input sanitization

Execute:
  pupuk_id: "1; DROP TABLE pupuks;"
  jumlah_input: "50' OR '1'='1"

Expected:
  ✓ Queries parameterized properly
  ✓ No SQL injection possible
  ✓ Validation prevents malicious input

Result: _____ PASS ☐ FAIL ☐
```

---

## ✅ SUMMARY CHECKLIST

### Core Functionality
- [ ] Database migration successful
- [ ] Model integration works
- [ ] Form displays correctly
- [ ] Calculation logic correct
- [ ] Status determination correct
- [ ] Result display works
- [ ] Routes configured properly

### Validation
- [ ] Empty inputs rejected
- [ ] Negative inputs rejected
- [ ] Non-numeric inputs rejected
- [ ] Non-existent pupuk rejected
- [ ] Error messages displayed

### UI/UX
- [ ] Form shows correctly
- [ ] Result shows correctly
- [ ] Status badges colored correctly
- [ ] Responsive design works
- [ ] Navigation works
- [ ] Error messages clear

### API (Optional)
- [ ] Pupuk list endpoint works
- [ ] Calculate endpoint works
- [ ] Error responses correct
- [ ] Authentication required
- [ ] JSON format correct

### Security
- [ ] CSRF protection
- [ ] Authorization checks
- [ ] Input validation
- [ ] SQL injection prevention
- [ ] XSS prevention

### Error Handling
- [ ] Null dosis handled
- [ ] Large numbers handled
- [ ] Small numbers handled
- [ ] Float precision correct
- [ ] Permission checks work

---

## 🎯 Pass Criteria

### Minimum Requirements
- [ ] At least 80% of tests pass
- [ ] All critical tests pass
- [ ] No security vulnerabilities
- [ ] No console errors

### Recommended
- [ ] 95%+ tests pass
- [ ] Zero critical issues
- [ ] Zero warnings
- [ ] Consistent performance

### Production Ready
- [ ] 100% tests pass
- [ ] Code reviewed
- [ ] Documentation complete
- [ ] Performance optimized
- [ ] Security verified

---

## 📊 Test Results Summary

```
┌────────────────────────────────────────┐
│ UNIT TESTS                             │
├────────────────────────────────────────┤
│ Calculation Logic: ___ / 4 PASS       │
│ Status Kurang: ___ / 3 PASS           │
│ Status Cukup: ___ / 4 PASS            │
│ Status Berlebih: ___ / 3 PASS         │
│ Total: ___ / 14 PASS                  │
└────────────────────────────────────────┘

┌────────────────────────────────────────┐
│ VALIDATION TESTS                       │
├────────────────────────────────────────┤
│ Empty pupuk_id: PASS ☐ FAIL ☐       │
│ Non-existent pupuk_id: PASS ☐ FAIL ☐ │
│ Empty jumlah_input: PASS ☐ FAIL ☐   │
│ Negative input: PASS ☐ FAIL ☐        │
│ Zero input: PASS ☐ FAIL ☐            │
│ Non-numeric input: PASS ☐ FAIL ☐     │
│ Valid input: PASS ☐ FAIL ☐           │
│ Total: ___ / 7 PASS                   │
└────────────────────────────────────────┘

┌────────────────────────────────────────┐
│ UI/UX TESTS                            │
├────────────────────────────────────────┤
│ Form page loads: PASS ☐ FAIL ☐       │
│ Form validation display: PASS ☐ FAIL ☐│
│ Result page display: PASS ☐ FAIL ☐   │
│ Status badge colors: PASS ☐ FAIL ☐   │
│ Responsive design: PASS ☐ FAIL ☐     │
│ Total: ___ / 5 PASS                   │
└────────────────────────────────────────┘

FINAL SCORE: ___ / 26 TESTS

✓ READY FOR PRODUCTION: YES ☐ NO ☐
```

---

**Date Tested**: _______________  
**Tested By**: _______________  
**Approved By**: _______________  
**Notes**: ___________________________________

---

**That's it! Happy Testing! 🎉**
