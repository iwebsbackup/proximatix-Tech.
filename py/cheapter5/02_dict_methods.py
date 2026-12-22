marks = {
    "vandna": 100,
    "Khushbu": 56,
    "jhaji": 89,
     0: "harry"
}

# print(marks.items())
# print(marks.keys())
# print(marks.values())

marks.update({"vandna":99, "renuka": 100})
print(marks)

# print(marks.get("vandna2")) # prints none
# print(marks["vandna2"]) # Return an error