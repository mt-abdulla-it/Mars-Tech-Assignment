#include <stdio.h>

int main(void) {
    int i, space, k, rows = 5;

    for (i = 1; i <= rows; ++i) {
        for (space = 1; space <= rows - i; ++space) {
            printf("  ");
        }
        for (k = 1; k <= 2 * i - 1; ++k) {
            printf("* ");
        }
        printf("\n");
    }

    return 0;
}
