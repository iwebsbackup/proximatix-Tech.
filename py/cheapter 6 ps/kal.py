import mysql.connector as mc
#Create the connection object   
myconn = mc.connect(host = "localhost", user = "root",password = "", database = "library")
print(myconn)