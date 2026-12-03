class rect:
    def __init__(self, length, width):
        self.__length = length
        self.__width = width

    def area(self):
        return self.__length * self.__width

    def __lt__(self, other):
        return self.area() < other.area()

print("Rectangle 1:")
l1 = int(input("Enter length:"))
w1 = int(input("Enter width:"))
r1 = rect(l1, w1)

print("Rectangle 2:")
l2 = int(input("Enter length:"))
w2 = int(input("Enter width:"))
r2 = rect(l2, w2)

print("Area of rect1:", r1.area())
print("Area of rect2:", r2.area())

if r1 > r2:
    print("\nRectangle 1 has greater area")
elif r1 < r2:
    print("\nRectangle 2 has greater area")
else:
    print("\nBoth rectangles have equal area")
