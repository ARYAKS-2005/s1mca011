class Bank:
    def __init__(self, accno, name, acctype, balance):
        self.accno = accno
        self.name = name
        self.acctype = acctype
        self.balance = balance

    def deposit(self, amount):
        self.balance = self.balance + amount
        print("Amount deposited successfully")

    def withdraw(self, amount):
        if amount <= self.balance:
            self.balance = self.balance - amount
            print("Amount withdrawn successfully")
        else:
            print("Insufficient balance")

    def display(self):
        print("\nAccount Details")
        print("Account Number:", self.accno)
        print("Name:", self.name)
        print("Account Type:", self.acctype)
        print("Balance:", self.balance)
accno = int(input("Enter account number: "))
name = input("Enter name: ")
acctype = input("Enter account type: ")
balance = float(input("Enter initial balance: "))

b1 = Bank(accno, name, acctype, balance)
b1.display()

amount = float(input("\nEnter amount to deposit: "))
b1.deposit(amount)
print("Balance after deposit:", b1.balance)

amount = float(input("\nEnter amount to withdraw: "))
b1.withdraw(amount)
print("Balance after withdrawal:", b1.balance)

b1.display()
