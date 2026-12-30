#include <stdio.h>

int main(void) {
    int i, space, k, rows = 5;
    int count = 0, count1 = 0;

    for (i = 1; i <= rows; ++i) {
        for (space = 1; space <= rows - i; ++space) {
            printf("  ");
            ++count;
        }
        k = 0;
        while (k != 2 * i - 1) {
            if (count <= rows - 1) {
                printf("%d ", i + k);
                ++count;
            } else {
                ++count1;
                printf("%d ", (i + k - 2 * count1));
            }
            ++k;
        }
        count1 = count = 0;
        printf("\n");
    }

    return 0;
}
