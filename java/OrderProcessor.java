/*
 Simple Java utility for order summarisation.
 Compile: javac OrderProcessor.java
 Run: java OrderProcessor orders.csv
 This demo reads a CSV of order items and outputs a summary.
*/
import java.io.*;
import java.util.*;

public class OrderProcessor {
    public static void main(String[] args) throws Exception{
        if(args.length<1){ System.out.println("Usage: java OrderProcessor orders.csv"); return; }
        String file = args[0];
        BufferedReader br = new BufferedReader(new FileReader(file));
        String line;
        double total=0;
        Map<String,Integer> counts = new LinkedHashMap<>();
        while((line=br.readLine())!=null){
            String[] p = line.split(",");
            if(p.length<3) continue;
            String name = p[0];
            int qty = Integer.parseInt(p[1]);
            double price = Double.parseDouble(p[2]);
            total += qty * price;
            counts.put(name, counts.getOrDefault(name,0)+qty);
        }
        System.out.println("Order summary");
        for(Map.Entry<String,Integer> e: counts.entrySet()){
            System.out.println(e.getKey()+" x"+e.getValue());
        }
        System.out.printf("Total: R%.2f\n", total);
    }
}
