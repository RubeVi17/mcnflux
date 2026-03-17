<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { Check, ChevronsUpDown, XIcon, CarIcon, PaletteIcon, GaugeIcon } from 'lucide-vue-next'
import { ref, computed } from 'vue'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover'
import { cn } from '@/lib/utils'
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/components/ui/command'

interface Props {
    show: boolean
    clientId: number
}

const props = defineProps<Props>()
const emit = defineEmits(['close'])

const vehicleForm = useForm({
    client_id: props.clientId,
    brand: '',
    model: '',
    year: new Date().getFullYear(),
    color: '',
    mileage: 0,
    plate: '',
    vin: '',
})

// 🚗 Catálogo de vehículos populares (top marcas y modelos)
const vehicleCatalog = [
    // Toyota
    { brand: 'Toyota', model: 'Corolla', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Camry', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'RAV4', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Tacoma', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Highlander', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Tundra', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Prius', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: '4Runner', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Sienna', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Avalon', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Sequoia', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Toyota', model: 'Venza', years: [2024, 2023, 2022, 2021, 2020] },
    
    // Honda
    { brand: 'Honda', model: 'Civic', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'Accord', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'CR-V', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'Pilot', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'Odyssey', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'Ridgeline', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'Insight', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'HR-V', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'Passport', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'Clarity', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Honda', model: 'Element', years: [2021, 2020, 2019, 2018] },
    { brand: 'Honda', model: 'S2000', years: [2009, 2008, 2007, 2006] },
    { brand: 'Honda', model: 'CR-Z', years: [2016, 2015, 2014, 2013] },
    { brand: 'Honda', model: 'Fit', years: [2020, 2019, 2018, 2017] },
    { brand: 'Honda', model: 'S660', years: [2020, 2019, 2018, 2017] },
    
    // Ford
    { brand: 'Ford', model: 'F-150', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ford', model: 'Mustang', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ford', model: 'Explorer', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ford', model: 'Escape', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ford', model: 'Edge', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ford', model: 'Ranger', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ford', model: 'Bronco', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ford', model: 'Fusion', years: [2020, 2019, 2018, 2017] },
    { brand: 'Ford', model: 'Focus', years: [2018, 2017, 2016, 2015] },
    { brand: 'Ford', model: 'Taurus', years: [2019, 2018, 2017, 2016] },
    { brand: 'Ford', model: 'C-Max', years: [2018, 2017, 2016, 2015] },
    { brand: 'Ford', model: 'GT', years: [2020, 2019, 2018, 2017] },
    { brand: 'Ford', model: 'Transit', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ford', model: 'E-Series', years: [2020, 2019, 2018, 2017] },
    { brand: 'Ford', model: 'Flex', years: [2019, 2018, 2017, 2016] },
    
    // Chevrolet
    { brand: 'Chevrolet', model: 'Silverado', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Equinox', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Traverse', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Malibu', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Tahoe', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Suburban', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Blazer', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Camaro', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Colorado', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Chevrolet', model: 'Impala', years: [2020, 2019, 2018, 2017] },
    { brand: 'Chevrolet', model: 'Cruze', years: [2019, 2018, 2017, 2016] },
    { brand: 'Chevrolet', model: 'Volt', years: [2019, 2018, 2017, 2016] },
    { brand: 'Chevrolet', model: 'Spark', years: [2020, 2019, 2018, 2017] },
    { brand: 'Chevrolet', model: 'Sonic', years: [2019, 2018, 2017, 2016] },
    { brand: 'Chevrolet', model: 'Avalanche', years: [2013, 2012, 2011, 2010] },
    { brand: 'Chevrolet', model: 'SSR', years: [2006, 2005, 2004, 2003] },
    { brand: 'Chevrolet', model: 'HHR', years: [2011, 2010, 2009, 2008] },
    { brand: 'Chevrolet', model: 'Cobalt', years: [2010, 2009, 2008, 2007] },
    { brand: 'Chevrolet', model: 'Caprice', years: [1996, 1995, 1994, 1993] },
    
    // Nissan
    { brand: 'Nissan', model: 'Sentra', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Altima', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Rogue', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Pathfinder', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Frontier', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Versa', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Maxima', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Leaf', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'GT-R', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Juke', years: [2017, 2016, 2015, 2014] },
    { brand: 'Nissan', model: 'Cube', years: [2014, 2013, 2012, 2011] },
    { brand: 'Nissan', model: 'Xterra', years: [2015, 2014, 2013, 2012] },
    { brand: 'Nissan', model: 'Murano', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Armada', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'Titan', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Nissan', model: 'NV200', years: [2020, 2019, 2018, 2017] },
    
    // Volkswagen
    { brand: 'Volkswagen', model: 'Jetta', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Volkswagen', model: 'Tiguan', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Volkswagen', model: 'Atlas', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Volkswagen', model: 'Passat', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Volkswagen', model: 'Taos', years: [2024, 2023, 2022, 2021] },
    { brand: 'Volkswagen', model: 'Golf', years: [2020, 2019, 2018, 2017] },
    { brand: 'Volkswagen', model: 'Beetle', years: [2019, 2018, 2017, 2016] },
    { brand: 'Volkswagen', model: 'Eos', years: [2015, 2014, 2013, 2012] },
    { brand: 'Volkswagen', model: 'Routan', years: [2014, 2013, 2012, 2011] },
    { brand: 'Volkswagen', model: 'Phaeton', years: [2016, 2015, 2014, 2013] },
    { brand: 'Volkswagen', model: 'Scirocco', years: [2017, 2016, 2015, 2014] },
    { brand: 'Volkswagen', model: 'Touareg', years: [2024, 2023, 2022, 2021, 2020] },

    
    // Mazda
    { brand: 'Mazda', model: 'Mazda3', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mazda', model: 'CX-5', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mazda', model: 'CX-9', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mazda', model: 'CX-30', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mazda', model: 'Mazda6', years: [2021, 2020, 2019, 2018] },
    { brand: 'Mazda', model: 'MX-5 Miata', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mazda', model: 'CX-3', years: [2020, 2019, 2018, 2017] },
    { brand: 'Mazda', model: 'RX-8', years: [2012, 2011, 2010, 2009] },
    { brand: 'Mazda', model: 'B-Series', years: [2009, 2008, 2007, 2006] },
    { brand: 'Mazda', model: 'MPV', years: [2016, 2015, 2014, 2013] },
    
    // Hyundai
    { brand: 'Hyundai', model: 'Elantra', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Hyundai', model: 'Tucson', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Hyundai', model: 'Santa Fe', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Hyundai', model: 'Palisade', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Hyundai', model: 'Kona', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Hyundai', model: 'Accent', years: [2020, 2019, 2018, 2017] },
    { brand: 'Hyundai', model: 'Veloster', years: [2020, 2019, 2018, 2017] },
    { brand: 'Hyundai', model: 'Ioniq', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Hyundai', model: 'Santa Cruz', years: [2024, 2023, 2022, 2021, 2020] },
    
    // Kia
    { brand: 'Kia', model: 'Forte', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Kia', model: 'Sportage', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Kia', model: 'Sorento', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Kia', model: 'Telluride', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Kia', model: 'Seltos', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Kia', model: 'Rio', years: [2020, 2019, 2018, 2017] },
    { brand: 'Kia', model: 'Stinger', years: [2020, 2019, 2018, 2017] },
    { brand: 'Kia', model: 'Niro', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Kia', model: 'Carnival', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Kia', model: 'Cadenza', years: [2020, 2019, 2018, 2017] },
    
    // Subaru
    { brand: 'Subaru', model: 'Outback', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Subaru', model: 'Forester', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Subaru', model: 'Crosstrek', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Subaru', model: 'Ascent', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Subaru', model: 'WRX', years: [2024, 2023, 2022, 2021, 2020] },

    // Mercedes-Benz
    { brand: 'Mercedes-Benz', model: 'C-Class', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mercedes-Benz', model: 'E-Class', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mercedes-Benz', model: 'S-Class', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mercedes-Benz', model: 'GLC', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mercedes-Benz', model: 'GLE', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mercedes-Benz', model: 'GLS', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mercedes-Benz', model: 'A-Class', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mercedes-Benz', model: 'CLA', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Mercedes-Benz', model: 'CLS', years: [2024, 2023, 2022, 2021, 2020] },

    // Audi
    { brand: 'Audi', model: 'A3', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Audi', model: 'A4', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Audi', model: 'A6', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Audi', model: 'Q5', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Audi', model: 'Q7', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Audi', model: 'Q3', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Audi', model: 'A5', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Audi', model: 'A7', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Audi', model: 'A8', years: [2024, 2023, 2022, 2021, 2020] },

    // BMW
    { brand: 'BMW', model: '3 Series', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: '5 Series', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: '7 Series', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: 'X3', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: 'X5', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: 'X7', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: 'Z4', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: 'M3', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: 'M5', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BMW', model: 'M8', years: [2024, 2023, 2022, 2021, 2020] },

    // Suzuki
    { brand: 'Suzuki', model: 'Swift', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Suzuki', model: 'Vitara', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Suzuki', model: 'Jimny', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Suzuki', model: 'S-Cross', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Suzuki', model: 'Baleno', years: [2020, 2019, 2018, 2017] },
    { brand: 'Suzuki', model: 'Celerio', years: [2020, 2019, 2018, 2017] },
    { brand: 'Suzuki', model: 'Alto', years: [2020, 2019, 2018, 2017] },
    { brand: 'Suzuki', model: 'Ertiga', years: [2024, 2023, 2022, 2021, 2020] },

    // Jeep
    { brand: 'Jeep', model: 'Wrangler', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Jeep', model: 'Grand Cherokee', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Jeep', model: 'Cherokee', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Jeep', model: 'Renegade', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Jeep', model: 'Compass', years: [2024, 2023, 2022, 2021, 2020] },

    // Dodge
    { brand: 'Dodge', model: 'Charger', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Dodge', model: 'Durango', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Dodge', model: 'Journey', years: [2020, 2019, 2018, 2017] },
    { brand: 'Dodge', model: 'Grand Caravan', years: [2020, 2019, 2018, 2017] },

    // Ram
    { brand: 'Ram', model: '1500', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ram', model: '2500', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Ram', model: '3500', years: [2024, 2023, 2022, 2021, 2020] },

    // JAC
    { brand: 'JAC', model: 'S2', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'JAC', model: 'S3', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'JAC', model: 'S5', years: [2024, 2023, 2022, 2021, 2020] },

    // BYD
    { brand: 'BYD', model: 'Han', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BYD', model: 'Tang', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BYD', model: 'Atto 3', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'BYD', model: 'F3', years: [2020, 2019, 2018, 2017] },

    // Lincoln
    { brand: 'Lincoln', model: 'Navigator', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Lincoln', model: 'Aviator', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Lincoln', model: 'Corsair', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Lincoln', model: 'Nautilus', years: [2024, 2023, 2022, 2021, 2020] },

    // Cadillac
    { brand: 'Cadillac', model: 'Escalade', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Cadillac', model: 'XT5', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Cadillac', model: 'XT6', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Cadillac', model: 'CT5', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'Cadillac', model: 'CT6', years: [2020, 2019, 2018, 2017] },

    // GMC
    { brand: 'GMC', model: 'Sierra', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'GMC', model: 'Terrain', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'GMC', model: 'Acadia', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'GMC', model: 'Yukon', years: [2024, 2023, 2022, 2021, 2020] },
    { brand: 'GMC', model: 'Canyon', years: [2024, 2023, 2022, 2021, 2020] },
]

// 🎨 Colores comunes
const commonColors = [
    { name: 'Blanco', hex: '#FFFFFF', border: '#E5E7EB' },
    { name: 'Negro', hex: '#000000' },
    { name: 'Gris', hex: '#6B7280' },
    { name: 'Plata', hex: '#C0C0C0' },
    { name: 'Rojo', hex: '#EF4444' },
    { name: 'Azul', hex: '#3B82F6' },
    { name: 'Azul Marino', hex: '#1E3A8A' },
    { name: 'Verde', hex: '#10B981' },
    { name: 'Amarillo', hex: '#EAB308' },
    { name: 'Naranja', hex: '#F97316' },
    { name: 'Café', hex: '#92400E' },
    { name: 'Otro', hex: '', border: '#E5E7EB' }
]

// Estados para los comboboxes
const openBrand = ref(false)
const openModel = ref(false)
const openYear = ref(false)
const searchBrand = ref('')
const searchModel = ref('')

// Obtener marcas únicas
const uniqueBrands = computed(() => {
    const brands = [...new Set(vehicleCatalog.map(v => v.brand))].sort()
    if (!searchBrand.value) return brands.slice(0, 10)
    
    const query = searchBrand.value.toLowerCase()
    return brands.filter(b => b.toLowerCase().includes(query))
})

// Modelos filtrados por marca seleccionada
const availableModels = computed(() => {
    if (!vehicleForm.brand) return []
    
    const models = vehicleCatalog
        .filter(v => v.brand === vehicleForm.brand)
        .map(v => v.model)
        .sort()
    
    if (!searchModel.value) return models
    
    const query = searchModel.value.toLowerCase()
    return models.filter(m => m.toLowerCase().includes(query))
})

// Años disponibles para el modelo seleccionado
const availableYears = computed(() => {
    if (!vehicleForm.brand || !vehicleForm.model) return []
    
    const vehicle = vehicleCatalog.find(
        v => v.brand === vehicleForm.brand && v.model === vehicleForm.model
    )
    
    return vehicle?.years || []
})

const selectBrand = (brand: string) => {
    vehicleForm.brand = brand
    vehicleForm.model = '' // Reset model cuando cambia marca
    vehicleForm.year = new Date().getFullYear()
    openBrand.value = false
    searchBrand.value = ''
}

const selectModel = (model: string) => {
    vehicleForm.model = model
    openModel.value = false
    searchModel.value = ''
    
    // Auto-seleccionar el año más reciente
    if (availableYears.value.length > 0) {
        vehicleForm.year = availableYears.value[0]
    }
}

const selectColor = (color: { name: string; hex: string }) => {
    vehicleForm.color = color.name
}

const handleSubmit = () => {
    vehicleForm.post(`/clients/${props.clientId}/vehicles/create`, {
        preserveScroll: true,
        onSuccess: () => {
            emit('close')
            vehicleForm.reset()
        },
    })
}

const handleClose = () => {
    emit('close')
    vehicleForm.reset()
    vehicleForm.clearErrors()
}
</script>

<template>
    <Dialog :open="show" @update:open="(val) => !val && handleClose()">
        <DialogContent class="max-w-2xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2 text-xl">
                    <div class="rounded-lg bg-blue-100 p-2">
                        <CarIcon class="h-5 w-5 text-blue-600" />
                    </div>
                    Registrar Nuevo Vehículo
                </DialogTitle>
                <DialogDescription>
                    Ingresa los datos del vehículo del cliente
                </DialogDescription>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Sección: Información del Vehículo -->
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2 border-b pb-2">
                        <CarIcon class="h-4 w-4 text-gray-600" />
                        Información del Vehículo
                    </h3>

                    <!-- Marca -->
                    <div class="space-y-2">
                        <Label for="brand">Marca *</Label>
                        <Popover v-model:open="openBrand">
                            <PopoverTrigger as-child>
                                <Button
                                    variant="outline"
                                    role="combobox"
                                    :aria-expanded="openBrand"
                                    class="w-full justify-between"
                                    :class="{ 'border-red-500': vehicleForm.errors.brand }"
                                >
                                    {{ vehicleForm.brand || 'Selecciona una marca' }}
                                    <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                                </Button>
                            </PopoverTrigger>
                            <PopoverContent class="w-full p-0">
                                <Command v-model:search-term="searchBrand">
                                    <CommandInput placeholder="Buscar marca..." />
                                    <CommandEmpty>No se encontró la marca</CommandEmpty>
                                    <CommandList class="max-h-[200px]">
                                        <CommandGroup>
                                            <CommandItem
                                                v-for="brand in uniqueBrands"
                                                :key="brand"
                                                :value="brand"
                                                @select="selectBrand(brand)"
                                            >
                                                <Check
                                                    :class="cn(
                                                        'mr-2 h-4 w-4',
                                                        vehicleForm.brand === brand ? 'opacity-100' : 'opacity-0'
                                                    )"
                                                />
                                                {{ brand }}
                                            </CommandItem>
                                        </CommandGroup>
                                    </CommandList>
                                </Command>
                            </PopoverContent>
                        </Popover>
                        <p v-if="vehicleForm.errors.brand" class="text-sm text-red-600">
                            {{ vehicleForm.errors.brand }}
                        </p>
                    </div>

                    <!-- Modelo -->
                    <div class="space-y-2">
                        <Label for="model">Modelo *</Label>
                        <Popover v-model:open="openModel" :disabled="!vehicleForm.brand">
                            <PopoverTrigger as-child>
                                <Button
                                    variant="outline"
                                    role="combobox"
                                    :aria-expanded="openModel"
                                    :disabled="!vehicleForm.brand"
                                    class="w-full justify-between"
                                    :class="{ 'border-red-500': vehicleForm.errors.model }"
                                >
                                    {{ vehicleForm.model || (vehicleForm.brand ? 'Selecciona un modelo' : 'Selecciona primero una marca') }}
                                    <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                                </Button>
                            </PopoverTrigger>
                            <PopoverContent class="w-full p-0">
                                <Command v-model:search-term="searchModel">
                                    <CommandInput placeholder="Buscar modelo..." />
                                    <CommandEmpty>No se encontró el modelo</CommandEmpty>
                                    <CommandList class="max-h-[200px]">
                                        <CommandGroup>
                                            <CommandItem
                                                v-for="model in availableModels"
                                                :key="model"
                                                :value="model"
                                                @select="selectModel(model)"
                                            >
                                                <Check
                                                    :class="cn(
                                                        'mr-2 h-4 w-4',
                                                        vehicleForm.model === model ? 'opacity-100' : 'opacity-0'
                                                    )"
                                                />
                                                {{ model }}
                                            </CommandItem>
                                        </CommandGroup>
                                    </CommandList>
                                </Command>
                            </PopoverContent>
                        </Popover>
                        <p v-if="vehicleForm.errors.model" class="text-sm text-red-600">
                            {{ vehicleForm.errors.model }}
                        </p>
                    </div>

                    <!-- Año -->
                    <div class="space-y-2">
                        <Label for="year">Año *</Label>
                        <Popover v-model:open="openYear" :disabled="!vehicleForm.model">
                            <PopoverTrigger as-child>
                                <Button
                                    variant="outline"
                                    role="combobox"
                                    :aria-expanded="openYear"
                                    :disabled="!vehicleForm.model"
                                    class="w-full justify-between"
                                    :class="{ 'border-red-500': vehicleForm.errors.year }"
                                >
                                    {{ vehicleForm.year || 'Selecciona un año' }}
                                    <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                                </Button>
                            </PopoverTrigger>
                            <PopoverContent class="w-full p-0">
                                <Command>
                                    <CommandList class="max-h-[200px]">
                                        <CommandGroup>
                                            <CommandItem
                                                v-for="year in availableYears"
                                                :key="year"
                                                :value="year.toString()"
                                                @select="() => { vehicleForm.year = year; openYear = false }"
                                            >
                                                <Check
                                                    :class="cn(
                                                        'mr-2 h-4 w-4',
                                                        vehicleForm.year === year ? 'opacity-100' : 'opacity-0'
                                                    )"
                                                />
                                                {{ year }}
                                            </CommandItem>
                                        </CommandGroup>
                                    </CommandList>
                                </Command>
                            </PopoverContent>
                        </Popover>
                        <p v-if="vehicleForm.errors.year" class="text-sm text-red-600">
                            {{ vehicleForm.errors.year }}
                        </p>
                    </div>

                    <!-- Color -->
                    <div class="space-y-2">
                        <Label class="flex items-center gap-2">
                            <PaletteIcon class="h-4 w-4" />
                            Color *
                        </Label>
                        <div class="grid grid-cols-6 gap-2">
                            <button
                                v-for="color in commonColors"
                                :key="color.name"
                                type="button"
                                @click="selectColor(color)"
                                :title="color.name"
                                :class="cn(
                                    'h-10 w-full rounded-lg border-2 transition-all hover:scale-110',
                                    vehicleForm.color === color.name
                                        ? 'border-blue-500 ring-2 ring-blue-200'
                                        : 'border-gray-300 hover:border-gray-400'
                                )"
                                :style="{ 
                                    backgroundColor: color.hex,
                                    borderColor: color.border || color.hex 
                                }"
                            >
                                <!-- X icon si hex es nulo -->
                                 <XIcon
                                    v-if="color.hex === ''"
                                    class="mx-auto h-5 w-5 text-gray-500"
                                />
                                <Check
                                    v-if="vehicleForm.color === color.name"
                                    :class="cn(
                                        'mx-auto h-5 w-5',
                                        color.name === 'Blanco' ? 'text-gray-600' : 'text-white'
                                    )"
                                />
                            </button>
                        </div>
                        <div class="flex items-center gap-2">
                            <Input
                                v-model="vehicleForm.color"
                                placeholder="O escribe un color personalizado"
                                class="flex-1"
                            />
                        </div>
                        <p v-if="vehicleForm.errors.color" class="text-sm text-red-600">
                            {{ vehicleForm.errors.color }}
                        </p>
                    </div>

                    <!-- Kilometraje -->
                    <div class="space-y-2">
                        <Label for="mileage" class="flex items-center gap-2">
                            <GaugeIcon class="h-4 w-4" />
                            Kilometraje *
                        </Label>
                        <div class="relative">
                            <Input
                                id="mileage"
                                v-model.number="vehicleForm.mileage"
                                type="number"
                                min="0"
                                step="1"
                                placeholder="0"
                                class="pr-12"
                            />
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                                km
                            </span>
                        </div>
                        <p v-if="vehicleForm.errors.mileage" class="text-sm text-red-600">
                            {{ vehicleForm.errors.mileage }}
                        </p>
                    </div>
                </div>

                <!-- Sección: Identificación -->
                <div class="space-y-4">
                    <h3 class="text-sm font-semibold text-gray-900 border-b pb-2">
                        Identificación del Vehículo
                    </h3>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- Placas -->
                        <div class="space-y-2">
                            <Label for="license_plate">Placas</Label>
                            <Input
                                id="license_plate"
                                v-model="vehicleForm.plate"
                                placeholder="ABC-123-D"
                                class="uppercase"
                                required
                            />
                            <p v-if="vehicleForm.errors.plate" class="text-sm text-red-600">
                                {{ vehicleForm.errors.plate }}
                            </p>
                        </div>

                        <!-- VIN -->
                        <div class="space-y-2">
                            <Label for="vin">VIN / Serie</Label>
                            <Input
                                id="vin"
                                v-model="vehicleForm.vin"
                                placeholder="1HGBH41JXMN109186"
                                maxlength="17"
                                class="uppercase"
                            />
                            <p v-if="vehicleForm.errors.vin" class="text-sm text-red-600">
                                {{ vehicleForm.errors.vin }}
                            </p>
                        </div>
                    </div>
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        class="cursor-pointer"
                        variant="outline"
                        @click="handleClose"
                        :disabled="vehicleForm.processing"
                    >
                        Cancelar
                    </Button>
                    <Button
                        type="submit"
                        :disabled="vehicleForm.processing"
                        class="bg-blue-600 hover:bg-blue-700 cursor-pointer"
                    >
                        <CarIcon v-if="!vehicleForm.processing" class="mr-2 h-4 w-4" />
                        {{ vehicleForm.processing ? 'Guardando...' : 'Registrar Vehículo' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>