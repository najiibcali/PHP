#include <ioStream>
#include <String> 

using namespace std;
int main(){

    string name;
    int Age;
    char GPA;
    double Grade;


    cout << 'Enter your name:' << endl;
    cin >> name;

    cout << 'Enter your age:' << endl;
    cin >> Age;

    cout << 'Enter your GPA:' << endl;
    cin >> GPA;

    cout << 'Enter your grade:' << endl;
    cin >> Grade;

    cout << "------ Student Information ------" << endl;

    cout << 'Name:' << name << endl;

    cout << 'Age:' << Age << endl;
    cout << 'GPA:' << GPA << endl;
    cout << 'Grade:' << Grade << endl;


    


}