import java.util.Scanner;
import java.io.File;
import java.util.Arrays;

public class Main {
    /**
     *
      * @param data
     * @return
     */
    public static int count9s(int[] data) {
        int n = 0;
        for (int num : data) {
            while (num > 0) {
                if (num % 10 == 9) {
                    n++;
                    break;
                }
                num /= 10;
            }
        }

        return n;
    }

    /**
     * Filters out 9s in array.
     * @param data
     * @return int[]
     */
    public static int[] filter9s(int[] data) {
        
    }

    /**
     *
     * @param args
     */
    public static void main(String[] args) {
        int[] x = new int[100];
        final String fileName = "src/Ex1_1.txt";
        File file = new File(fileName);
        int numberCounter = 0;

        try {
            Scanner fileInput = new Scanner(file);

            for (int i = 0; i < x.length; i++) {
                if (fileInput.hasNextInt()) {
                    x[i] = fileInput.nextInt();
                    numberCounter++;
                } else {
                    break;
                }
            }

        } catch (Exception e) {
            System.out.println("Cannot Fetch File");
        }

        int[] newArr = Arrays.copyOf(x, 14);

        System.out.println(count9s(newArr));
    }
}
