num=[]
n=int(input("Enter the number of elements in the list:"))
print("Enter the numbers:")
for x in range(n) :
    x=int(input(" "))
    num.append(x)
print("List is :",num)
print("Positive numbers:")
for x in num:
    if(x>0):
        print(x)
