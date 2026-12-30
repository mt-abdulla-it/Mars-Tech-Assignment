#include <stdio.h>

int main(void) {
    int i, j;
    char input = 'E';
    char alphabet = 'A';

    for (i = 1; i <= (input - 'A' + 1); ++i) {
        for (j = 1; j <= i; ++j) {
            printf("%c ", alphabet);
        }
        ++alphabet;
        printf("\n");
    }

    return 0;
}
