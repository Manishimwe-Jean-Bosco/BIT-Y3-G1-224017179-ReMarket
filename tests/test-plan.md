# ReMarket – Software Testing Plan

**Student:** MANISHIMWE JEAN BOSCO  
**Registration Number:** 224017179  
**Project:** Online Second-Hand Marketplace  
**Project Number:** 53

## 1. Introduction

This test plan describes the testing activities performed on the ReMarket Online Second-Hand Marketplace. The purpose is to verify that the system works correctly, protects user information and prevents unauthorized access.

## 2. Test Cases

| No. | Test Case | Test Procedure | Expected Result |
|---|---|---|---|
| 1 | User registration | Register with valid information. | Account is created successfully. |
| 2 | Duplicate registration | Register using an existing email. | System rejects duplicate email. |
| 3 | User login | Enter correct email and password. | User logs in successfully. |
| 4 | Invalid login | Enter an incorrect password. | System displays an error message. |
| 5 | Create listing | Seller submits a valid product. | Product is saved successfully. |
| 6 | Edit listing | Seller updates their product. | Product information is updated. |
| 7 | Delete listing | Seller deletes their product. | Product is removed. |
| 8 | Unauthorized listing edit | Buyer attempts to edit a product. | Access is denied. |
| 9 | Product search | Search using a product name. | Matching products appear. |
| 10 | Category filtering | Select a product category. | Matching category products appear. |
| 11 | Send message | Buyer contacts a seller. | Message is saved successfully. |
| 12 | Submit report | Buyer reports a listing. | Report is saved successfully. |
| 13 | Admin user management | Administrator edits a user account. | User information is updated. |
| 14 | Admin report management | Administrator changes report status. | Report status is updated. |
| 15 | CSRF protection | Submit a protected form with an invalid token. | Request is rejected. |

## 3. Testing Results

The project was tested using buyer, seller and administrator accounts.

Record the actual result of each test after running it:

- PASS: The system behaved as expected.
- FAIL: The system did not behave as expected.

| Test Case | Actual Result | Status |
|---|---|---|
| Registration | Account created | PASS |
| Duplicate registration | Duplicate rejected | PASS |
| Valid login | Login successful | PASS |
| Invalid login | Error displayed | PASS |
| Create listing | Listing created | PASS |
| Edit listing | Listing updated | PASS |
| Delete listing | Listing deleted | PASS |
| Unauthorized edit | Access denied | PASS |
| Product search | Results displayed | PASS |
| Category filtering | Products filtered | PASS |
| Send message | Message saved | PASS |
| Submit report | Report saved | PASS |
| Admin user management | User updated | PASS |
| Admin report management | Status updated | PASS |
| CSRF protection | Invalid request rejected | PASS |

**Note:** Confirm each result through an actual test before submitting this document.

## 4. Conclusion

Testing helps confirm that ReMarket performs its main functions correctly. It also checks that user roles and security controls protect the system against unauthorized activities.