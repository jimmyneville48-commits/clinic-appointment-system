# Use case diagram

Who can do what in the Clinic Appointment System.

```mermaid
flowchart LR
    Patient(["Patient"])
    Doctor(["Doctor"])
    Admin(["Admin"])

    subgraph System["Clinic Appointment System"]
        UC1(["Register and log in"])
        UC2(["Book an appointment"])
        UC3(["Modify or cancel an appointment"])
        UC4(["View appointment history"])
        UC5(["Receive email reminders"])
        UC6(["View agenda"])
        UC7(["Confirm or refuse an appointment"])
        UC8(["Write consultation report"])
        UC9(["Manage doctors and specialties"])
        UC10(["View all appointments"])
        UC11(["View statistics"])
    end

    Patient --- UC1
    Patient --- UC2
    Patient --- UC3
    Patient --- UC4
    Patient --- UC5

    Doctor --- UC1
    Doctor --- UC6
    Doctor --- UC7
    Doctor --- UC8

    Admin --- UC1
    Admin --- UC9
    Admin --- UC10
    Admin --- UC11
```