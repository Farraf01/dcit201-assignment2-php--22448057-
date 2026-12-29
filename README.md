# dcit201-assignment2-php--22448057-

### Question 1: Encapsulation

**Difference between private and readonly**

Private is an access modifier that prevents a property from being accessed directly outside its class. Only methods inside the class can access or modify it.

Readonly means that a property can only be assigned once. After it has been initialized, its value cannot be changed.

**Why is $studentId public and readonly while $scores is private?**

The `$studentId` property is public so that other parts of the program can read the student's ID directly. It is readonly because a student's ID should not change after the record has been created.

The `$scores` property is private because scores should not be accessed or changed directly from outside the class. They must be added through the `addScore()` method, which checks that the course code and score are valid. This protects the student's academic record from invalid changes.




### Question 2: Inheritance

**Why can SmartPhone use $this->name but not $this->sku?**

SmartPhone can use `$this->name` because the name property is protected in the Product class. Protected properties can be accessed by child classes.

However, SmartPhone cannot directly use `$this->sku` because the SKU property is private in the Product class. Private properties can only be accessed directly inside the class where they are declared. SmartPhone can access the SKU through the public `getSku()` method.

**Overriding getSku() in FoodItem**

When I tried to override `getSku()` inside FoodItem, PHP produced this error:

```text
Fatal error: Cannot override final method Product::getSku()
```

This happens because the `getSku()` method was declared as final in the Product class. A final method cannot be overridden by any child class.

This protects the original method and ensures that child classes use the implementation provided by the parent class.



### QUESTION 3 - POLYMORPHISM

How does checkout() produce different results without changing its code?

The checkout() function uses polymorphism. It accepts any object that implements the PaymentMethod interface. Each payment class has its own implementation of getName() and getFee(). When checkout() calls these methods, PHP automatically uses the implementation belonging to the object passed to it. This allows the same function to produce different results for Mobile Money, Card, Cash and Bank Transfer without checking the object's class.

What would be needed to add a Gift Voucher payment method?

To support a Gift Voucher, I would create a new GiftVoucher class that implements the PaymentMethod interface. The class would provide its own getName() and getFee() methods according to the gift voucher's rules.

What would not need to change?

The existing checkout() function would not need to change because it already accepts any object that implements the PaymentMethod interface. The existing payment classes would also remain unchanged.





### Question 4: Abstraction

**Why is export() final while formatHeader() and formatRow() are abstract?**

The `export()` method is final because the general steps of exporting a report should remain the same for every exporter. These steps include creating the header, processing each row and adding the footer. Making it final prevents child classes from changing this process.

The `formatHeader()` and `formatRow()` methods are abstract because different export formats require different ways of displaying information. CSV uses commas to separate values, while Markdown uses headings and tables. Each child class must provide its own implementation of these methods.

**Compare the roles of the interface, abstract class and trait.**

The interface (`Exportable`) defines the methods that an exportable class must have. It provides a common contract for the exporters.

The abstract class (`ReportExporter`) provides the shared exporting process, stores the report title and date, and defines abstract methods that the child classes must implement. It also contains the common footer functionality.

The trait (`Timestampable`) provides the reusable `stamp()` method, which generates the report date. It allows the timestamp functionality to be reused without creating another parent class.

In summary, the interface defines what a class must do, the abstract class provides shared structure and behaviour, and the trait provides reusable functionality.