#include <stdio.h>

int main(void) {
    int i, j, rows = 5;

    for (i = rows; i >= 1; --i) {
        for (j = 1; j <= i; ++j) {
            printf("%d ", j);
        }
        printf("\n");
    }

    return 0;
}
