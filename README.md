# COMP23111 – Milestone 1: Database Design

## Background
Kilburnazon, a newly established delivery company led by CEO Elon Bazos, requires a database to reflect its organizational structure and operations.  
As the lead database engineer, the goal of Milestone 1 is to design a logical and normalized schema that minimizes redundancy, avoids anomalies, and prepares for implementation in later stages.

---

## Tasks

### Task 1 – Entity Relationship Diagram (ERD)
An ERD was created in **Crow’s Foot notation** to capture entities, attributes, and relationships based on the provided requirements.  

![ERD](ERD.png)

---

### Task 2 – Normalisation to 3NF
The ERD was normalized step-by-step to **Third Normal Form (3NF)**, ensuring minimal redundancy and logically connected relations.  

![3NF](3NF.png)

---

### Task 3 – Physical Data Model
A physical schema was designed, specifying **relations, attributes, data types, and constraints**. This ensures the database is practical for implementation.  

![Physical Data Model](Physical%20Data%20Model.png)

---

## Report Structure
The accompanying report expands on:
- **ERD Design Choices** (≤500 words)  
- **Normalization Process and 3NF justification** (≤500 words)  
- **Physical Data Model with attribute types and constraints** (≤500 words)  

---

## Notes
- ERD is in **Crow’s Foot notation** as required.  
- Normalisation followed 1NF → 2NF → 3NF progression.  
- Physical model includes `PK`/`FK`, attribute data types, and `NOT NULL` constraints.  
