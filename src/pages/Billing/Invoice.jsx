import PageMeta from "../../components/common/PageMeta";
import PageBreadcrumb from "../../components/common/PageBreadCrumb";
import ComponentCard from "../../components/common/ComponentCard";
import Badge from "../../components/ui/badge/Badge";
import DataTable from "../../components/tables/DataTable";
import { FaRegEdit } from "react-icons/fa";
import { MdDeleteSweep } from "react-icons/md";
import { useModal } from "../../hooks/useModal";
import { Modal } from "../../components/ui/modal";
import Label from "../../components/form/Label";
import Input from "../../components/form/input/InputField";
import Button from "../../components/ui/button/Button";

export default function Allocation() {
  const { isOpen, openModal, closeModal } = useModal();

  // Define the table data using the interface
  const tableData = [
    {
      id: 1,
      photo: "/images/user/user-17.jpg",
      name: "Lindsey Curtis",
      role: "Web Designer",
      projectName: "Agency Website",
      team: {
        images: [
          "/images/user/user-22.jpg",
          "/images/user/user-23.jpg",
          "/images/user/user-24.jpg",
        ],
      },
      budget: "3.9K",
      status: "Active",
    },
    {
      id: 2,
      photo: "/images/user/user-18.jpg",
      name: "Kaiya George",
      role: "Project Manager",

      projectName: "Technology",
      team: {
        images: ["/images/user/user-25.jpg", "/images/user/user-26.jpg"],
      },
      budget: "24.9K",
      status: "Pending",
    },
    {
      id: 3,
      photo: "/images/user/user-17.jpg",
      name: "Zain Geidt",
      role: "Content Writing",

      projectName: "Blog Writing",
      team: {
        images: ["/images/user/user-27.jpg"],
      },
      budget: "12.7K",
      status: "Active",
    },
    {
      id: 4,
      photo: "/images/user/user-20.jpg",
      name: "Abram Schleifer",
      role: "Digital Marketer",

      projectName: "Social Media",
      team: {
        images: [
          "/images/user/user-28.jpg",
          "/images/user/user-29.jpg",
          "/images/user/user-30.jpg",
        ],
      },
      budget: "2.8K",
      status: "Cancel",
    },
    {
      id: 5,
      photo: "/images/user/user-21.jpg",
      name: "Carla George",
      role: "Front-end Developer",

      projectName: "Website",
      team: {
        images: [
          "/images/user/user-31.jpg",
          "/images/user/user-32.jpg",
          "/images/user/user-33.jpg",
        ],
      },
      budget: "4.5K",
      status: "Active",
    },
  ];
  const columns = [
    {
      label: "User",
      render: (row) => (
        <div className="flex items-center gap-3">
          <img
            src={row.photo}
            alt={row.name}
            className="w-10 h-10 rounded-full"
          />
          <div>
            <div className="font-medium text-gray-800 dark:text-white/90">
              {row.name}
            </div>
            <div className="text-xs text-gray-400">{row.role}</div>
          </div>
        </div>
      ),
    },
    {
      label: "Project",
      key: "projectName",
    },
    {
      label: "Status",
      render: (row) => (
        <Badge
          size="sm"
          color={
            row.status === "Active"
              ? "success"
              : row.status === "Pending"
                ? "warning"
                : "error"
          }
        >
          {row.status}
        </Badge>
      ),
    },
    {
      label: "Budget",
      key: "budget",
    },
  ];
  return (
    <>
      <PageMeta
        title="Invoice"
        description="This is React.js Student Dashboard page for TailAdmin - React.js Tailwind CSS Admin Dashboard Template"
      />
      <PageBreadcrumb pageTitle="Invoice" />
      <div className="space-y-6">
        <ComponentCard
          title="Invoice List"
          // desc="desc"
          action={
            <button
              onClick={openModal}
              className="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600"
            >
              + Create
            </button>
          }
        >
          <DataTable
            columns={columns}
            data={tableData}
            actions={(row) => (
              <div className="flex items-center justify-center gap-2">
                <button
                  onClick={() => console.log("edit", row.id)}
                  className="h-8 w-8 flex items-center justify-center rounded-md bg-warning-300 text-white hover:bg-warning-400"
                  // title="Edit"
                >
                  <FaRegEdit />
                </button>
                <button
                  onClick={() => console.log("delete", row.id)}
                  className="h-8 w-8 flex items-center justify-center rounded-md bg-red-500 text-white hover:bg-red-600"
                  // title="Delete"
                >
                  <MdDeleteSweep />
                </button>
              </div>
            )}
          />
        </ComponentCard>
      </div>
      {/* modal create */}
      <Modal isOpen={isOpen} onClose={closeModal} className="max-w-[700px] m-4">
        <div className="relative w-full p-4 overflow-y-auto bg-white no-scrollbar rounded-3xl dark:bg-gray-900 lg:p-11">
          <div className="px-2 pr-14">
            <h4 className="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90">
              Create Invoice
            </h4>
            <p className="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7">
              Update your details to keep your profile up-to-date.
            </p>
          </div>
          <form className="flex flex-col">
            <div className="px-2 overflow-y-auto custom-scrollbar">
              <div className="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
                <div>
                  <Label>Country</Label>
                  <Input type="text" value="United States" />
                </div>

                <div>
                  <Label>City/State</Label>
                  <Input type="text" value="Arizona, United States." />
                </div>

                <div>
                  <Label>Postal Code</Label>
                  <Input type="text" value="ERT 2489" />
                </div>

                <div>
                  <Label>TAX ID</Label>
                  <Input type="text" value="AS4568384" />
                </div>
              </div>
            </div>
            <div className="flex items-center gap-3 px-2 mt-6 lg:justify-end">
              <Button size="sm" variant="outline" onClick={closeModal}>
                Close
              </Button>
              <Button size="sm" >
                Save Changes
              </Button>
            </div>
          </form>
        </div>
      </Modal>
    </>
  );
}
